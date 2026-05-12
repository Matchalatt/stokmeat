<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductionResource\Pages;
use App\Models\Production;
use App\Models\ProductBatch; 
use Carbon\Carbon; 
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get; 
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

// Import komponen Form
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;

// Import komponen Table
use Filament\Tables\Columns\TextColumn;

// [BARU] Import komponen Infolist untuk tampilan View
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class ProductionResource extends Resource
{
    protected static ?string $model = Production::class;

    protected static ?string $navigationIcon = 'heroicon-o-scissors';
    
    protected static ?string $navigationLabel = 'Produksi (Slicing)';
    protected static ?string $navigationGroup = 'Operasional';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Produksi & Bahan Baku')
                    ->description('Pilih lot/batch daging utuh yang akan dipotong dan catat susutnya.')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('reference_number')
                                ->label('Nomor Referensi')
                                ->default(function () {
                                    $date = Carbon::now()->format('Ymd'); 
                                    
                                    $latestRecord = Production::whereDate('created_at', Carbon::today())->count();
                                    $sequence = str_pad($latestRecord + 1, 4, '0', STR_PAD_LEFT); 
                                    
                                    return 'PRD-' . $date . '-' . $sequence;
                                })
                                ->readOnly() 
                                ->required()
                                ->unique(ignoreRecord: true),
                                
                            DatePicker::make('production_date')
                                ->label('Tanggal Produksi')
                                ->default(now())
                                ->required(),
                        ]),
                        
                        Grid::make(3)->schema([
                            Select::make('input_product_batch_id')
                                ->label('Pilih Batch Daging Utuh (Bahan Baku)')
                                ->relationship(
                                    name: 'inputBatch', 
                                    titleAttribute: 'batch_number',
                                    modifyQueryUsing: fn (Builder $query) => $query->where('current_qty', '>', 0) 
                                )
                                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->product->name} - Batch: {$record->batch_number} (Sisa: {$record->current_qty} Kg)")
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live() 
                                ->columnSpan(2),
                                
                            TextInput::make('qty_used')
                                ->label('Kuantitas Dipakai')
                                ->numeric()
                                ->minValue(0.1)
                                ->maxValue(fn (Get $get) => ProductBatch::find($get('input_product_batch_id'))?->current_qty ?? 999999)
                                ->helperText(fn (Get $get) => $get('input_product_batch_id') 
                                    ? 'Stok maksimal: ' . (ProductBatch::find($get('input_product_batch_id'))?->current_qty ?? 0) . ' Kg' 
                                    : 'Pilih batch terlebih dahulu.')
                                ->suffix('Kg')
                                ->required()
                                ->live() 
                                ->columnSpan(1),
                        ]),

                        TextInput::make('waste_kg')
                            ->label('Total Waste / Susut Lemak')
                            ->numeric()
                            ->default(0)
                            ->suffix('Kg')
                            ->live() 
                            ->helperText('Sisa pemotongan yang tidak bisa dijual.'),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan Tambahan')
                            ->columnSpanFull(),
                    ]),

                Section::make('Output Barang Jadi (Hasil Slicing)')
                    ->description('Tambahkan data daging slice yang dihasilkan dari proses ini.')
                    ->schema([
                        Repeater::make('productionOutputs')
                            ->relationship() 
                            ->live() 
                            ->rule(function (Get $get) {
                                return function (string $attribute, $value, \Closure $fail) use ($get) {
                                    $qtyUsed = (float) $get('qty_used');
                                    $waste = (float) $get('waste_kg');
                                    
                                    $totalOutput = 0;
                                    foreach ($value as $item) {
                                        $totalOutput += (float) ($item['qty_produced'] ?? 0);
                                    }
                                    
                                    $totalKeseluruhan = $totalOutput + $waste;
                                    
                                    if (abs($qtyUsed - $totalKeseluruhan) > 0.01) {
                                        $fail("Gagal! Neraca tidak seimbang. Input ({$qtyUsed} Kg) tidak sama dengan total Output + Waste ({$totalKeseluruhan} Kg).");
                                    }
                                };
                            })
                            ->schema([
                                Select::make('product_id')
                                    ->label('Produk Hasil')
                                    ->relationship('product', 'name', fn (Builder $query) => $query->where('type', 'finished_good'))
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->columnSpan(2),
                                TextInput::make('qty_produced')
                                    ->label('Hasil (Kg)')
                                    ->numeric()
                                    ->minValue(0.1)
                                    ->suffix('Kg')
                                    ->required()
                                    ->live() 
                                    ->columnSpan(1),
                                DatePicker::make('expired_date')
                                    ->label('Tgl. Kedaluwarsa')
                                    ->required()
                                    ->columnSpan(1),
                            ])
                            ->columns(4)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Hasil Potongan')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['product_id'] ?? null ? \App\Models\Product::find($state['product_id'])?->name : 'Item Baru'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_number')
                    ->label('No. Referensi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('production_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('inputBatch.product.name')
                    ->label('Bahan Baku Dipakai')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('qty_used')
                    ->label('Jml Dipakai')
                    ->numeric()
                    ->suffix(' Kg')
                    ->sortable(),
                TextColumn::make('waste_kg')
                    ->label('Waste')
                    ->numeric()
                    ->suffix(' Kg')
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('production_date', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Tombol View sudah ada, sekarang akan memicu infolist()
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
                InfolistSection::make('Informasi Produksi & Bahan Baku')
                    ->schema([
                        TextEntry::make('reference_number')
                            ->label('Nomor Referensi'),
                        TextEntry::make('production_date')
                            ->label('Tanggal Produksi')
                            ->date(),
                        TextEntry::make('inputBatch.product.name')
                            ->label('Bahan Baku (Daging Utuh)'),
                        TextEntry::make('inputBatch.batch_number')
                            ->label('Dari Batch/Lot'),
                        TextEntry::make('qty_used')
                            ->label('Kuantitas Dipakai')
                            ->suffix(' Kg')
                            ->weight('bold'),
                        TextEntry::make('waste_kg')
                            ->label('Total Waste (Susut)')
                            ->suffix(' Kg')
                            ->color('danger'),
                        TextEntry::make('notes')
                            ->label('Catatan Tambahan')
                            ->columnSpanFull(),
                    ])->columns(3),

                InfolistSection::make('Output Barang Jadi (Hasil Slicing)')
                    ->schema([
                        RepeatableEntry::make('productionOutputs')
                            ->label('')
                            ->schema([
                                TextEntry::make('product.name')
                                    ->label('Produk Hasil Slicing'),
                                TextEntry::make('qty_produced')
                                    ->label('Jumlah Hasil')
                                    ->suffix(' Kg')
                                    ->weight('bold')
                                    ->color('success'),
                            ])->columns(2)
                    ]),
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
            'index' => Pages\ListProductions::route('/'),
            'create' => Pages\CreateProduction::route('/create'),
        ];
    }
}