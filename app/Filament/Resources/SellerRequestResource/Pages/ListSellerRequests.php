<?php

namespace App\Filament\Resources\SellerRequestResource\Pages;

use App\Filament\Resources\SellerRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSellerRequests extends ListRecords
{
    protected static string $resource = SellerRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Jangan ada action create, seller requests hanya bisa dibuat dari form registrasi
        ];
    }
}
