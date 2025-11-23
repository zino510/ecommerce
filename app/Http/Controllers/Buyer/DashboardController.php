<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display buyer dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Cart count
        $cartCount = $user->cart?->items()->count() ?? 0;

        // Wishlist count
        $wishlistCount = $user->wishlist?->items()->count() ?? 0;

        // Orders stats
        $totalOrders = $user->orders()->count();
        $pendingOrders = $user->orders()->whereIn('status', ['pending', 'processing'])->count();

        // Recent orders
        $recentOrders = $user->orders()->with(['items.product'])->latest()->take(5)->get();

        return view('buyer.dashboard', compact('cartCount', 'wishlistCount', 'totalOrders', 'pendingOrders', 'recentOrders'));
    }
}
