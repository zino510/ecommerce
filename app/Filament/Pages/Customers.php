<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Models\Order;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Customers extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Pelanggan';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static string $view = 'filament.pages.customers';

    public function getViewData(): array
    {
        try {
            // Total Pelanggan
            $totalCustomers = User::count() ?? 0;
            $activeCustomers = Order::select('user_id')
                ->distinct()
                ->count() ?? 0;
            $newCustomersThisMonth = User::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count() ?? 0;

            // Top Customers by Order Value
            $topCustomers = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->selectRaw('users.id, users.name, users.email, COUNT(orders.id) as order_count, SUM(orders.total_amount) as total_spent')
                ->groupBy('users.id', 'users.name', 'users.email')
                ->orderBy('total_spent', 'desc')
                ->limit(20)
                ->get();

            // Customer by Status
            $customersByStatus = User::selectRaw('COALESCE(status, "active") as status, COUNT(*) as count')
                ->groupBy('status')
                ->get();

            // Recent Customers
            $recentCustomers = User::orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            return [
                'totalCustomers' => $totalCustomers,
                'activeCustomers' => $activeCustomers,
                'newCustomersThisMonth' => $newCustomersThisMonth,
                'topCustomers' => $topCustomers,
                'customersByStatus' => $customersByStatus,
                'recentCustomers' => $recentCustomers,
            ];
        } catch (\Exception $e) {
            return [
                'totalCustomers' => 0,
                'activeCustomers' => 0,
                'newCustomersThisMonth' => 0,
                'topCustomers' => collect(),
                'customersByStatus' => collect(),
                'recentCustomers' => collect(),
            ];
        }
    }
}
