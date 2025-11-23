<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            // Hanya seller yang bisa akses
            if (!auth()->user()->isSeller()) {
                abort(403, 'Hanya seller yang dapat mengakses fitur ini.');
            }
            return $next($request);
        });
    }

    /**
     * Display list of seller's orders (dari products mereka)
     */
    public function index(Request $request)
    {
        // Get all orders yang berisi produk dari seller ini
        $sellerProductIds = auth()->user()->products()->pluck('id');

        $query = OrderItem::whereIn('product_id', $sellerProductIds)
            ->with(['order', 'product', 'seller']);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        // Filter by search (customer name)
        if ($request->has('search') && $request->search) {
            $query->whereHas('order.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $orderItems = $query->latest()
            ->paginate(15);

        // Calculate stats
        $totalSales = OrderItem::whereIn('product_id', $sellerProductIds)
            ->sum('price');

        $totalOrders = OrderItem::whereIn('product_id', $sellerProductIds)
            ->distinct('order_id')
            ->count('order_id');

        $pendingOrders = OrderItem::whereIn('product_id', $sellerProductIds)
            ->whereHas('order', function ($q) {
                $q->where('status', 'pending');
            })
            ->distinct('order_id')
            ->count('order_id');

        return view('seller.sales.index', compact('orderItems', 'totalSales', 'totalOrders', 'pendingOrders'));
    }

    /**
     * Show order item detail
     */
    public function show($orderId)
    {
        $order = Order::with(['items.product', 'items.seller', 'address', 'payment', 'user'])
            ->findOrFail($orderId);

        // Check if seller has products in this order
        $sellerProductIds = auth()->user()->products()->pluck('id');
        $hasAccess = $order->items()->whereIn('product_id', $sellerProductIds)->exists();

        if (!$hasAccess) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        return view('seller.sales.show', compact('order'));
    }

    /**
     * Update order status (hanya untuk seller's products)
     */
    public function updateStatus(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        // Check if seller has products in this order
        $sellerProductIds = auth()->user()->products()->pluck('id');
        $hasAccess = $order->items()->whereIn('product_id', $sellerProductIds)->exists();

        if (!$hasAccess) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        // Only update items that belong to this seller
        $order->items()
            ->whereIn('product_id', $sellerProductIds)
            ->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
