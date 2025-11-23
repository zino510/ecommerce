<?php

namespace App\Filament\Resources;

use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProductResource\Pages;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Produk';
    protected static ?string $label = 'Produk';
    protected static ?string $navigationGroup = 'Manajemen Produk';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Produk')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Produk')
                            ->required()
                            ->placeholder('Masukkan judul produk'),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(4)
                            ->placeholder('Jelaskan detail produk'),
                        
                        Forms\Components\Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->required(),
                        
                        Forms\Components\Select::make('condition')
                            ->label('Kondisi Barang')
                            ->options([
                                'new' => 'Baru',
                                'like-new' => 'Seperti Baru',
                                'good' => 'Bagus',
                                'fair' => 'Cukup Baik',
                            ])
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Harga & Stok')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->label('Harga (Rp)')
                            ->required()
                            ->numeric()
                            ->placeholder('0',)
                            ->prefix('Rp'),
                        
                        Forms\Components\TextInput::make('stock')
                            ->label('Stok')
                            ->required()
                            ->numeric()
                            ->default(1),
                        
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Dipublikasikan',
                                'sold' => 'Terjual',
                            ])
                            ->default('draft'),
                    ])->columns(3),

                Forms\Components\Section::make('Informasi Tambahan')
                    ->schema([
                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi')
                            ->placeholder('Kota/Provinsi'),
                        
                        Forms\Components\TextInput::make('weight')
                            ->label('Berat (kg)')
                            ->numeric(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('stock')
                    ->label('Stok')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'gray' => 'draft',
                        'success' => 'published',
                        'danger' => 'sold',
                    ]),
                
                Tables\Columns\TextColumn::make('condition')
                    ->label('Kondisi')
                    ->badge(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Dipublikasikan',
                        'sold' => 'Terjual',
                    ]),
                
                Tables\Filters\SelectFilter::make('condition')
                    ->options([
                        'new' => 'Baru',
                        'like-new' => 'Seperti Baru',
                        'good' => 'Bagus',
                        'fair' => 'Cukup Baik',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Hanya view, tidak edit
            ])
            ->bulkActions([
                // Remove bulk actions karena admin tidak bisa edit/delete
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    /**
     * Authorization Methods - Admin hanya bisa VIEW, tidak bisa CREATE/EDIT/DELETE
     * Seller mengelola produk mereka di seller panel
     */
    public static function canCreate(): bool
    {
        return false; // Hanya seller bisa create produk, bukan admin
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false; // Hanya seller bisa edit produk, bukan admin
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false; // Hanya seller bisa delete produk, bukan admin
    }

    public static function canDeleteAny(): bool
    {
        return false; // Disable bulk delete
    }
}

