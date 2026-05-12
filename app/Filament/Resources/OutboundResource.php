<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OutboundResource\Pages;
use App\Models\Outbound;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Illuminate\Support\Facades\Auth;

// Import untuk fitur Infolist (View Detail)
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class OutboundResource extends Resource
{
    protected static ?string $model = Outbound::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-up-on-square-stack';

    protected static ?string $navigationLabel = 'Barang Keluar (Outbound)';

    protected static ?string $slug = 'barang-keluar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Penjualan')
                    ->description('Detail transaksi dan pelanggan.')
                    ->schema([
                        Select::make('contact_id')
                            ->relationship('contact', 'name', fn ($query) => $query->where('type', 'customer'))
                            ->label('Pelanggan/Customer')
                            ->required()
                            ->searchable()
                            ->preload(),
                        
                        // Logika nomor urut harian otomatis
                        TextInput::make('reference_number')
                            ->label('Nomor Invoice/Nota')
                            ->default(function () {
                                $prefix = 'OUT'; 
                                $dateStr = date('Ymd');
                        
                                // Mencari record terakhir pada hari ini
                                $lastRecord = \App\Models\Outbound::where('reference_number', 'like', "{$prefix}-{$dateStr}-%")
                                    ->orderBy('reference_number', 'desc')
                                    ->first();
                        
                                if ($lastRecord) {
                                    // Ambil 4 digit terakhir dan tambah 1
                                    $lastSequence = (int) substr($lastRecord->reference_number, -4);
                                    $nextSequence = $lastSequence + 1;
                                } else {
                                    $nextSequence = 1;
                                }
                        
                                // Format angka dengan padding 0 di depan (contoh: 0001)
                                return "{$prefix}-{$dateStr}-" . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
                            })
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->readOnly(), // Mencegah user mengedit dan mengacaukan urutan
                            
                        DatePicker::make('outbound_date')
                            ->label('Tanggal Penjualan')
                            ->default(now())
                            ->required(),
                        Hidden::make('processed_by')
                            ->default(fn () => Auth::id()),
                    ])->columns(3),

                Section::make('Daftar Pesanan Daging')
                    ->description('Sistem akan otomatis memotong stok menggunakan metode FIFO berdasarkan tanggal kedaluwarsa terdekat.')
                    ->schema([
                        Repeater::make('items')
                            ->label('Item Pesanan')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Produk Daging')
                                    ->options(Product::all()->pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->columnSpan(3),
                                TextInput::make('qty')
                                    ->label('Jumlah (Kg)')
                                    ->numeric()
                                    ->inputMode('decimal')
                                    ->required()
                                    ->minValue(0.01)
                                    ->columnSpan(2),
                            ])
                            ->columns(5)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Baris Pesanan'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_number')
                    ->label('No. Invoice')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('outbound_date')
                    ->label('Tgl Keluar')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('processedBy.name')
                    ->label('Staf/Sales')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                // Fitur View yang menampilkan Infolist
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    // Tampilan statis (read-only) saat tombol View diklik
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Informasi Penjualan')
                    ->schema([
                        TextEntry::make('contact.name')
                            ->label('Pelanggan'),
                        TextEntry::make('reference_number')
                            ->label('Nomor Invoice/Nota'),
                        TextEntry::make('outbound_date')
                            ->label('Tanggal Penjualan')
                            ->date(),
                        TextEntry::make('processedBy.name')
                            ->label('Staf/Sales'),
                    ])->columns(4),

                InfolistSection::make('Daftar Pesanan Daging')
                    ->description('Rincian item daging yang dikeluarkan dari gudang.')
                    ->schema([
                        RepeatableEntry::make('details')
                            ->label('')
                            ->schema([
                                TextEntry::make('productBatch.product.name') 
                                    ->label('Produk Daging'),
                                TextEntry::make('qty_sold')
                                    ->label('Jumlah (Kg)'),
                            ])->columns(2)
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOutbounds::route('/'),
            'create' => Pages\CreateOutbound::route('/create'),
            'edit' => Pages\EditOutbound::route('/{record}/edit'),
        ];
    }
}