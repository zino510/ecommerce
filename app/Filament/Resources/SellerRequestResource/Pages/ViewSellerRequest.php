<?php

namespace App\Filament\Resources\SellerRequestResource\Pages;

use App\Filament\Resources\SellerRequestResource;
use App\Models\SellerRequest;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSellerRequest extends ViewRecord
{
    protected static string $resource = SellerRequestResource::class;

    protected function getHeaderActions(): array
    {
        $record = $this->record;
        
        $actions = [];

        if ($record->status === 'pending') {
            $actions[] = Actions\Action::make('approve')
                ->label('Setujui Permintaan')
                ->color('success')
                ->icon('heroicon-o-check')
                ->action(function(SellerRequest $record) {
                    $record->approve(auth()->id());
                    $this->redirect($this->getResource()::getUrl('index'));
                })
                ->requiresConfirmation()
                ->modalHeading('Setujui Permintaan Penjual?')
                ->modalSubheading('Akun penjual akan diaktifkan dan dapat mulai berjualan')
                ->modalButton('Ya, Setujui');

            $actions[] = Actions\Action::make('reject')
                ->label('Tolak Permintaan')
                ->color('danger')
                ->icon('heroicon-o-x-mark')
                ->form([
                    \Filament\Forms\Components\Textarea::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->required()
                        ->placeholder('Jelaskan alasan penolakan...'),
                ])
                ->action(function(SellerRequest $record, array $data) {
                    $record->reject(auth()->id(), $data['rejection_reason']);
                    $this->redirect($this->getResource()::getUrl('index'));
                })
                ->modalHeading('Tolak Permintaan Penjual?')
                ->modalButton('Ya, Tolak');
        }

        return $actions;
    }
}
