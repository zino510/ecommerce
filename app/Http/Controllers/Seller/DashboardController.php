<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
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
     * Display seller dashboard
     */
    public function index()
    {
        $sellerProductIds = auth()->user()->products()->pluck('id');

        // Calculate stats
        $totalOrders = OrderItem::whereIn('product_id', $sellerProductIds)
            ->distinct('order_id')
            ->count('order_id');

        $totalRevenue = OrderItem::whereIn('product_id', $sellerProductIds)
            ->sum('price');

        $pendingOrders = OrderItem::whereIn('product_id', $sellerProductIds)
            ->whereHas('order', function ($q) {
                $q->where('status', 'pending');
            })
            ->distinct('order_id')
            ->count('order_id');

        // Recent orders
        $recentOrders = OrderItem::whereIn('product_id', $sellerProductIds)
            ->with(['order'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                return $item->order;
            })
            ->unique('id')
            ->take(3);

        return view('seller.dashboard', compact('totalOrders', 'totalRevenue', 'pendingOrders', 'recentOrders'));
    }
}
