<?php

namespace App\Filament\Resources\SellerRequestResource\Pages;

use App\Filament\Resources\SellerRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSellerRequest extends EditRecord
{
    protected static string $resource = SellerRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
