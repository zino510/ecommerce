<?php

namespace App\Filament\Pages;

use App\Models\Product;
use Filament\Pages\Page;

class Inventory extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Inventaris';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Manajemen Produk';
    protected static string $view = 'filament.pages.inventory';

    public function getViewData(): array
    {
        try {
            $lowStockProducts = Product::where('stock', '<', 10)
                ->orderBy('stock', 'asc')
                ->get();
            
            $outOfStockProducts = Product::where('stock', '<=', 0)
                ->orderBy('stock', 'asc')
                ->get();
            
            $totalProducts = Product::count() ?? 0;
            $totalStock = Product::sum('stock') ?? 0;
            $averageStock = Product::avg('stock') ?? 0;

            return [
                'lowStockProducts' => $lowStockProducts,
                'outOfStockProducts' => $outOfStockProducts,
                'totalProducts' => $totalProducts,
                'totalStock' => $totalStock,
                'averageStock' => round($averageStock, 2),
            ];
        } catch (\Exception $e) {
            return [
                'lowStockProducts' => collect(),
                'outOfStockProducts' => collect(),
                'totalProducts' => 0,
                'totalStock' => 0,
                'averageStock' => 0,
            ];
        }
    }
}
