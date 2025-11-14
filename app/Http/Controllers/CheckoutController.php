<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display checkout form
     */
    public function index()
    {
        $user = auth()->user();
        $cart = $user->cart;

        if (!$cart || $cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $addresses = $user->addresses;
        $defaultAddress = $addresses->first();
        $cartItems = $cart->items()->with('product')->get();
        $subtotal = $cart->getSubtotal();
        $shippingFee = $cart->getShippingFee();
        $total = $cart->getTotal();

        return view('checkout.index', compact(
            'cart', 'cartItems', 'addresses', 'defaultAddress',
            'subtotal', 'shippingFee', 'total'
        ));
    }

    /**
     * Process checkout and create order
     */
    public function process(Request $request)
    {
        $validated = $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:bank_transfer,e_wallet,cod',
            'notes' => 'nullable|string|max:500'
        ]);

        $user = auth()->user();
        $cart = $user->cart;

        if (!$cart || $cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        // Verify address belongs to user
        $address = Address::where('id', $validated['address_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = $cart->getSubtotal();
            $shippingFee = $cart->getShippingFee();
            $totalAmount = $subtotal + $shippingFee;

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address_id' => $address->id,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null
            ]);

            // Create order items from cart
            foreach ($cart->items()->with('product')->get() as $cartItem) {
                $product = $cartItem->product;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'seller_id' => $product->user_id,
                    'qty' => $cartItem->qty,
                    'unit_price' => $cartItem->unit_price,
                    'item_total' => $cartItem->getSubtotal()
                ]);

                // Reduce product stock
                $product->decrement('stock', $cartItem->qty);
            }

            // Clear cart
            $cart->clear();

            DB::commit();

            return redirect()->route('order.show', $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan ke pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Add or update address during checkout
     */
    public function saveAddress(Request $request)
    {
        $validated = $request->validate([
            'label' => 'required|string|max:50',
            'receiver_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'address_line' => 'required|string|max:255',
            'city' => 'required|string|max:50',
            'province' => 'required|string|max:50',
            'postal_code' => 'required|string|max:10'
        ]);

        $address = Address::create([
            'user_id' => auth()->id(),
            ...$validated
        ]);

        return response()->json([
            'success' => true,
            'address' => $address
        ]);
    }
}