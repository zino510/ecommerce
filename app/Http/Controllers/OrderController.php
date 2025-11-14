<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display list of user's orders
     */
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['items.product', 'address', 'payment'])
            ->latest()
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show order detail
     */
    public function show($orderId)
    {
        $order = Order::with(['items.product', 'items.seller', 'address', 'payment', 'user'])
            ->findOrFail($orderId);

        // Check if order belongs to user
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel order (if allowed)
     */
    public function cancel($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$order->canBeCancelled()) {
            return redirect()->back()->with('error', 'Pesanan tidak bisa dibatalkan!');
        }

        // Refund stock
        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->qty);
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan!');
    }

    /**
     * Mark order as received
     */
    public function markAsReceived($orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'shipped') {
            return redirect()->back()->with('error', 'Hanya pesanan yang sedang dikirim yang dapat dikonfirmasi!');
        }

        $order->update(['status' => 'delivered']);

        return redirect()->back()->with('success', 'Terima kasih! Pesanan dikonfirmasi sebagai diterima.');
    }

    /**
     * Add review for order item
     */
    public function addReview(Request $request, $orderItemId)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        $orderItem = OrderItem::with('order')->findOrFail($orderItemId);

        // Check if user owns the order
        if ($orderItem->order->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if order is delivered
        if (!$orderItem->order->isDelivered()) {
            return redirect()->back()->with('error', 'Hanya bisa review setelah pesanan diterima!');
        }

        // Check if already reviewed
        if ($orderItem->hasReview()) {
            return redirect()->back()->with('error', 'Produk ini sudah direview!');
        }

        Review::create([
            'product_id' => $orderItem->product_id,
            'user_id' => auth()->id(),
            'order_item_id' => $orderItemId,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null
        ]);

        return redirect()->back()->with('success', 'Review berhasil ditambahkan!');
    }

    /**
     * Get invoices
     */
    public function downloadInvoice($orderId)
    {
        $order = Order::with(['items.product', 'address', 'user'])
            ->findOrFail($orderId);

        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        // Generate PDF or download
        // You can use packages like barryvdh/laravel-dompdf
        return view('orders.invoice', compact('order'));
    }
}
