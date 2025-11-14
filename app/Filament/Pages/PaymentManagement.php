<?php

namespace App\Filament\Pages;

use App\Models\Payment;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class PaymentManagement extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Pembayaran';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Penjualan';
    protected static string $view = 'filament.pages.payment-management';

    public function getViewData(): array
    {
        try {
            $totalPayments = Payment::count() ?? 0;
            $totalRevenue = Payment::where('status', 'completed')->sum('amount') ?? 0;
            $pendingPayments = Payment::where('status', 'pending')->count() ?? 0;
            $failedPayments = Payment::where('status', 'failed')->count() ?? 0;
            
            $paymentsByMethod = Payment::selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('payment_method')
                ->get();

            $recentPayments = Payment::orderBy('created_at', 'desc')
                ->limit(20)
                ->get();

            $paymentsByStatus = Payment::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get();

            $monthlyRevenue = Payment::selectRaw('DATE(created_at) as date, SUM(amount) as total')
                ->where('status', 'completed')
                ->groupBy('date')
                ->orderBy('date', 'desc')
                ->limit(30)
                ->get();

            return [
                'totalPayments' => $totalPayments,
                'totalRevenue' => $totalRevenue,
                'pendingPayments' => $pendingPayments,
                'failedPayments' => $failedPayments,
                'paymentsByMethod' => $paymentsByMethod,
                'recentPayments' => $recentPayments,
                'paymentsByStatus' => $paymentsByStatus,
                'monthlyRevenue' => $monthlyRevenue,
            ];
        } catch (\Exception $e) {
            return [
                'totalPayments' => 0,
                'totalRevenue' => 0,
                'pendingPayments' => 0,
                'failedPayments' => 0,
                'paymentsByMethod' => collect(),
                'recentPayments' => collect(),
                'paymentsByStatus' => collect(),
                'monthlyRevenue' => collect(),
            ];
        }
    }
}
