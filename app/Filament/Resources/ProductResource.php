<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Models\Category; 
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Import untuk Form Components
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;

// Import untuk Table Columns
use Filament\Tables\Columns\TextColumn;

// Import khusus untuk State Management (Otomatisasi form SKU)
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;

// [BARU] Import komponen Infolist untuk tampilan View
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    
    protected static ?string $navigationLabel = 'Products (Barang)';

    /**
     * Fungsi bantuan untuk men-generate SKU secara dinamis
     */
    public static function generateSKU(Get $get, Set $set)
    {
        $type = $get('type');
        $categoryId = $get('category_id');
        $name = $get('name');

        if (!$type || !$categoryId || !$name) {
            return;
        }

        $prefixType = $type === 'raw_material' ? 'RAW' : 'FIN';

        $category = Category::find($categoryId);
        $prefixCategory = $category ? strtoupper(substr($category->name, 0, 3)) : 'XXX';

        $words = explode(' ', $name);
        $prefixName = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $prefixName .= strtoupper(substr($word, 0, 1));
            }
        }
        $prefixName = substr($prefixName, 0, 3);

        $uniqueCode = strtoupper(Str::random(3));

        $sku = "{$prefixType}-{$prefixCategory}-{$prefixName}-{$uniqueCode}";
        $set('sku', $sku);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('type')
                    ->label('Tipe Produk')
                    ->options([
                        'raw_material' => 'Bahan Baku (Daging Utuh)',
                        'finished_good' => 'Barang Jadi (Daging Slice)',
                    ])
                    ->required()
                    ->live() 
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::generateSKU($get, $set);
                    }),

                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Kategori')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live() 
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::generateSKU($get, $set);
                    }),

                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true) 
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        self::generateSKU($get, $set);
                    }),

                TextInput::make('sku')
                    ->label('SKU / Kode Barang')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->helperText('SKU akan terisi otomatis berdasarkan Tipe, Kategori, dan Nama.')
                    ->readOnly(), 

                TextInput::make('buy_price')
                    ->label('Harga Beli')
                    ->numeric()
                    ->prefix('Rp'),

                TextInput::make('sell_price')
                    ->label('Harga Jual')
                    ->numeric()
                    ->prefix('Rp'),

                TextInput::make('min_stock')
                    ->label('Stok Minimum')
                    ->required()
                    ->numeric()
                    ->default(0),

                TextInput::make('unit')
                    ->label('Satuan')
                    ->required()
                    ->default('Kg')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'raw_material' => 'Bahan Baku',
                        'finished_good' => 'Barang Jadi',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'raw_material' => 'warning',  
                        'finished_good' => 'success', 
                        default => 'gray',
                    }),
                TextColumn::make('sell_price')
                    ->label('Harga Jual')
                    ->money('IDR') 
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                // [BARU] Menambahkan tombol View di sebelah tombol Edit
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // [BARU] Menambahkan Infolist untuk mempercantik tampilan View Detail
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Informasi Utama')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Produk')
                            ->weight('bold'),
                        TextEntry::make('sku')
                            ->label('SKU / Kode Barang')
                            ->copyable() // Memungkinkan user menyalin SKU dengan sekali klik
                            ->copyMessage('SKU berhasil disalin!'),
                        TextEntry::make('category.name')
                            ->label('Kategori'),
                        TextEntry::make('type')
                            ->label('Tipe Produk')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'raw_material' => 'Bahan Baku',
                                'finished_good' => 'Barang Jadi',
                                default => $state,
                            })
                            ->color(fn (string $state): string => match ($state) {
                                'raw_material' => 'warning',
                                'finished_good' => 'success',
                                default => 'gray',
                            }),
                    ])->columns(2),

                InfolistSection::make('Harga & Manajemen Stok')
                    ->schema([
                        TextEntry::make('buy_price')
                            ->label('Harga Beli')
                            ->money('IDR'),
                        TextEntry::make('sell_price')
                            ->label('Harga Jual')
                            ->money('IDR'),
                        TextEntry::make('min_stock')
                            ->label('Stok Minimum Peringatan'),
                        TextEntry::make('unit')
                            ->label('Satuan Ukur'),
                    ])->columns(4),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}