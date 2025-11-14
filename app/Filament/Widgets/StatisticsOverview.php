<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatisticsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', \App\Models\Product::count())
                ->description('Total produk di sistem')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success')
                ->icon('heroicon-m-shopping-bag'),

            Stat::make('Total Orders', \App\Models\Order::count())
                ->description('Pesanan yang telah dibuat')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info')
                ->icon('heroicon-m-document-text'),

            Stat::make('Revenue', 'Rp ' . number_format(\App\Models\Order::sum('total_amount'), 0, ',', '.'))
                ->description('Total pendapatan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning')
                ->icon('heroicon-m-banknotes'),

            Stat::make('Users', \App\Models\User::count())
                ->description('Total pengguna terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->icon('heroicon-m-users'),
        ];
    }
}
