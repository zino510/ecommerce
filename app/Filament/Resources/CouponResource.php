<?php

namespace App\Filament\Resources;

use App\Models\Coupon;
use App\Filament\Resources\CouponResource\Pages;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CouponResource extends Resource
{
    protected static ?string $model = Coupon::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationLabel = 'Kupon';
    protected static ?string $label = 'Kupon';
    protected static ?string $navigationGroup = 'Promosi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kupon')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Kupon')
                            ->required()
                            ->unique(),
                        Forms\Components\TextInput::make('description')
                            ->label('Deskripsi')
                            ->maxLength(255),
                        Forms\Components\Select::make('discount_type')
                            ->label('Tipe Diskon')
                            ->options([
                                'fixed' => 'Nominal Tetap',
                                'percentage' => 'Persentase',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('discount_value')
                            ->label('Nilai Diskon')
                            ->numeric()
                            ->required(),
                        Forms\Components\TextInput::make('minimum_order_value')
                            ->label('Nilai Pembelian Minimum')
                            ->numeric(),
                        Forms\Components\TextInput::make('usage_limit')
                            ->label('Batas Penggunaan')
                            ->numeric(),
                        Forms\Components\DateTimePicker::make('valid_from')
                            ->label('Berlaku Dari'),
                        Forms\Components\DateTimePicker::make('valid_until')
                            ->label('Berlaku Sampai'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Deskripsi')
                    ->limit(50),
                Tables\Columns\TextColumn::make('discount_type')
                    ->label('Tipe')
                    ->formatStateUsing(fn ($state) => $state === 'fixed' ? 'Nominal' : 'Persentase'),
                Tables\Columns\TextColumn::make('discount_value')
                    ->label('Nilai Diskon')
                    ->sortable(),
                Tables\Columns\TextColumn::make('usage_count')
                    ->label('Digunakan')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('discount_type')
                    ->label('Tipe Diskon')
                    ->options([
                        'fixed' => 'Nominal Tetap',
                        'percentage' => 'Persentase',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
        ];
    }
}
