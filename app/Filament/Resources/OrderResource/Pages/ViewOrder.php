<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit Pesanan')
                ->icon('heroicon-m-pencil'),
            Actions\DeleteAction::make()
                ->label('Hapus Pesanan')
                ->icon('heroicon-m-trash'),
        ];
    }
}
