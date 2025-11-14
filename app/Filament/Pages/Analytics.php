<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class Analytics extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Analitik';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.analytics';

    public function getViewData(): array
    {
        try {
            $totalRevenue = Order::sum('total_amount') ?? 0;
            $totalOrders = Order::count() ?? 0;
            $totalProducts = Product::count() ?? 0;
            $totalUsers = User::count() ?? 0;
            
            $ordersThisMonth = Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count() ?? 0;
            
            $revenueThisMonth = Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_amount') ?? 0;
            
            $topProducts = Product::withCount('reviews')
                ->orderBy('reviews_count', 'desc')
                ->limit(5)
                ->get();
            
            $recentOrders = Order::latest('created_at')
                ->limit(10)
                ->get();

            return [
                'totalRevenue' => $totalRevenue,
                'totalOrders' => $totalOrders,
                'totalProducts' => $totalProducts,
                'totalUsers' => $totalUsers,
                'ordersThisMonth' => $ordersThisMonth,
                'revenueThisMonth' => $revenueThisMonth,
                'topProducts' => $topProducts,
                'recentOrders' => $recentOrders,
            ];
        } catch (\Exception $e) {
            return [
                'totalRevenue' => 0,
                'totalOrders' => 0,
                'totalProducts' => 0,
                'totalUsers' => 0,
                'ordersThisMonth' => 0,
                'revenueThisMonth' => 0,
                'topProducts' => collect(),
                'recentOrders' => collect(),
            ];
        }
    }
}
