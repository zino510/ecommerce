<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's cart
     */
    public function index()
    {
        $cart = auth()->user()->cart;

        if (!$cart) {
            $cart = Cart::create(['user_id' => auth()->id()]);
        }

        $cartItems = $cart->items()->with('product.images')->get();
        $subtotal = $cart->getSubtotal();
        $shippingFee = $cart->getShippingFee();
        $total = $cart->getTotal();

        return view('cart.index', compact('cart', 'cartItems', 'subtotal', 'shippingFee', 'total'));
    }

    /**
     * Add product to cart
     */
    public function add($productId, Request $request)
    {
        $product = Product::findOrFail($productId);
        $quantity = $request->input('quantity', 1);

        if (!$product->isInStock()) {
            return redirect()->back()->with('error', 'Produk sudah terjual habis!');
        }

        if ($quantity > $product->stock) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        $cart = auth()->user()->cart ?? Cart::create(['user_id' => auth()->id()]);

        $existingItem = $cart->items()->where('product_id', $productId)->first();

        if ($existingItem) {
            $newQty = $existingItem->qty + $quantity;
            if ($newQty > $product->stock) {
                return redirect()->back()->with('error', 'Stok tidak mencukupi!');
            }
            $existingItem->update(['qty' => $newQty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'qty' => $quantity,
                'unit_price' => $product->price
            ]);
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    /**
     * Update cart item quantity
     */
    public function update($cartItemId, Request $request)
    {
        $cartItem = CartItem::findOrFail($cartItemId);
        $quantity = $request->input('quantity', 1);

        // Verify item belongs to user's cart
        if ($cartItem->cart->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($quantity < 1) {
            $cartItem->delete();
        } elseif ($quantity > $cartItem->product->stock) {
            return response()->json(['error' => 'Stok tidak mencukupi!'], 422);
        } else {
            $cartItem->update(['qty' => $quantity]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Remove item from cart
     */
    public function remove($cartItemId)
    {
        $cartItem = CartItem::findOrFail($cartItemId);

        // Verify item belongs to user's cart
        if ($cartItem->cart->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized');
        }

        $cartItem->delete();
        return redirect()->back()->with('success', 'Produk dihapus dari keranjang!');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        $cart = auth()->user()->cart;
        if ($cart) {
            $cart->clear();
        }
        return redirect()->route('cart.index')->with('success', 'Keranjang kosong!');
    }

    /**
     * Get cart summary (JSON)
     */
    public function getSummary()
    {
        $cart = auth()->user()->cart ?? Cart::create(['user_id' => auth()->id()]);

        return response()->json([
            'items_count' => $cart->getTotalItems(),
            'subtotal' => $cart->getSubtotal(),
            'shipping_fee' => $cart->getShippingFee(),
            'total' => $cart->getTotal()
        ]);
    }
}