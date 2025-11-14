<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Reports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Reports';
    protected static string $view = 'filament.pages.reports';

    public function getViewData(): array
    {
        try {
            // Statistik Penjualan
            $totalRevenue = Order::sum('total_amount') ?? 0;
            $totalOrders = Order::count() ?? 0;
            $averageOrderValue = Order::avg('total_amount') ?? 0;
            
            $ordersThisMonth = Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count() ?? 0;
            
            $revenueThisMonth = Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total_amount') ?? 0;

            // Produk terlaris - using simple query without with()
            $topProducts = Product::select('products.id', 'products.name')
                ->selectRaw('COUNT(order_items.id) as total_sold')
                ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                ->groupBy('products.id', 'products.name')
                ->orderBy('total_sold', 'desc')
                ->limit(10)
                ->get();

            // Kategori terlaris
            $topCategories = Product::select('categories.id', 'categories.name')
                ->selectRaw('COUNT(order_items.id) as total_sold')
                ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get();

            // Statistik Pengguna
            $totalUsers = User::count() ?? 0;
            $newUsersThisMonth = User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count() ?? 0;
            $activeUsers = Order::select('user_id')
                ->distinct()
                ->count() ?? 0;

            // Statistik Produk
            $totalProducts = Product::count() ?? 0;
            $activeProducts = Product::where('stock', '>', 0)->count() ?? 0;
            $inactiveProducts = Product::where('stock', '<=', 0)->count() ?? 0;

            return [
                'totalRevenue' => $totalRevenue,
                'totalOrders' => $totalOrders,
                'averageOrderValue' => round($averageOrderValue, 2),
                'ordersThisMonth' => $ordersThisMonth,
                'revenueThisMonth' => $revenueThisMonth,
                'topProducts' => $topProducts,
                'topCategories' => $topCategories,
                'totalUsers' => $totalUsers,
                'newUsersThisMonth' => $newUsersThisMonth,
                'activeUsers' => $activeUsers,
                'totalProducts' => $totalProducts,
                'activeProducts' => $activeProducts,
                'inactiveProducts' => $inactiveProducts,
            ];
        } catch (\Exception $e) {
            return [
                'totalRevenue' => 0,
                'totalOrders' => 0,
                'averageOrderValue' => 0,
                'ordersThisMonth' => 0,
                'revenueThisMonth' => 0,
                'topProducts' => collect(),
                'topCategories' => collect(),
                'totalUsers' => 0,
                'newUsersThisMonth' => 0,
                'activeUsers' => 0,
                'totalProducts' => 0,
                'activeProducts' => 0,
                'inactiveProducts' => 0,
            ];
        }
    }
}
