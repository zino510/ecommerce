<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SellerRequestResource\Pages;
use App\Models\SellerRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Group;

class SellerRequestResource extends Resource
{
    protected static ?string $model = SellerRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    
    protected static ?string $navigationLabel = 'Verifikasi Penjual';
    
    protected static ?string $modelLabel = 'Permintaan Penjual';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Pengguna')
                    ->schema([
                        Forms\Components\TextInput::make('user.name')
                            ->label('Nama Pengguna')
                            ->disabled(),
                        Forms\Components\TextInput::make('user.email')
                            ->label('Email')
                            ->disabled(),
                    ])
                    ->columns(2),

                Section::make('Informasi Toko')
                    ->schema([
                        Forms\Components\TextInput::make('store_name')
                            ->label('Nama Toko')
                            ->disabled(),
                        Forms\Components\Textarea::make('store_description')
                            ->label('Deskripsi Toko')
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('phone_number')
                            ->label('No. Telepon')
                            ->disabled(),
                    ])
                    ->columns(2),

                Section::make('Alamat Bisnis')
                    ->schema([
                        Forms\Components\TextInput::make('address')
                            ->label('Alamat')
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('city')
                            ->label('Kota')
                            ->disabled(),
                        Forms\Components\TextInput::make('province')
                            ->label('Provinsi')
                            ->disabled(),
                        Forms\Components\TextInput::make('postal_code')
                            ->label('Kode Pos')
                            ->disabled(),
                    ])
                    ->columns(3),

                Section::make('Identitas & Verifikasi')
                    ->schema([
                        Forms\Components\TextInput::make('id_type')
                            ->label('Jenis ID')
                            ->disabled(),
                        Forms\Components\TextInput::make('id_number')
                            ->label('Nomor ID')
                            ->disabled(),
                    ])
                    ->columns(2),

                Section::make('Informasi Bank')
                    ->schema([
                        Forms\Components\TextInput::make('bank_name')
                            ->label('Nama Bank')
                            ->disabled(),
                        Forms\Components\TextInput::make('bank_account')
                            ->label('Nomor Rekening')
                            ->disabled(),
                        Forms\Components\TextInput::make('bank_account_name')
                            ->label('Atas Nama Rekening')
                            ->disabled(),
                    ])
                    ->columns(3),

                Section::make('Status Verifikasi')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Menunggu Verifikasi',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                            ])
                            ->disabled(),
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Alasan Penolakan')
                            ->disabled(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Pengguna')
                    ->searchable(),
                TextColumn::make('store_name')
                    ->label('Nama Toko')
                    ->searchable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'danger' => 'rejected',
                        'warning' => 'pending',
                        'success' => 'approved',
                    ])
                    ->formatStateUsing(fn(string $state): string => match($state) {
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => $state,
                    }),
                TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Menunggu Verifikasi',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Setujui')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->visible(fn(SellerRequest $record): bool => $record->status === 'pending')
                    ->action(fn(SellerRequest $record) => $record->approve(auth()->id()))
                    ->requiresConfirmation()
                    ->modalHeading('Setujui Permintaan Penjual')
                    ->modalSubheading('Akun penjual akan segera diaktifkan')
                    ->modalButton('Ya, Setujui'),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->icon('heroicon-o-x-mark')
                    ->visible(fn(SellerRequest $record): bool => $record->status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Alasan Penolakan')
                            ->required(),
                    ])
                    ->action(fn(SellerRequest $record, array $data) => $record->reject(auth()->id(), $data['rejection_reason']))
                    ->modalHeading('Tolak Permintaan Penjual'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSellerRequests::route('/'),
            'view' => Pages\ViewSellerRequest::route('/{record}'),
        ];
    }
}
