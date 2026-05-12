<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InboundResource\Pages;
use App\Models\Inbound;
use Carbon\Carbon; 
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

// [BARU] Import komponen Infolist untuk tampilan View
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class InboundResource extends Resource
{
    protected static ?string $model = Inbound::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-on-square-stack';
    
    protected static ?string $navigationLabel = 'Barang Masuk (Inbound)';

    protected static ?string $slug = 'barang-masuk';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Penerimaan')
                    ->description('Detail transaksi dan supplier pengirim daging.')
                    ->schema([
                        Select::make('contact_id') 
                            ->relationship('contact', 'name', fn ($query) => $query->where('type', 'supplier'))
                            ->label('Supplier')
                            ->required()
                            ->searchable()
                            ->preload(),
                            
                        TextInput::make('reference_number')
                            ->label('Nomor Penerimaan (Inbound ID)')
                            ->default(function () {
                                $date = Carbon::now()->format('Ymd'); 
                                
                                $latestRecord = Inbound::whereDate('created_at', Carbon::today())->count();
                                $sequence = str_pad($latestRecord + 1, 4, '0', STR_PAD_LEFT);
                                
                                return 'IN-' . $date . '-' . $sequence; 
                            })
                            ->readOnly() 
                            ->required()
                            ->unique(ignoreRecord: true),
                            
                        DatePicker::make('inbound_date')
                            ->label('Tanggal Terima')
                            ->default(now())
                            ->required(),
                            
                        Hidden::make('received_by')
                            ->default(fn () => Auth::id()),
                    ])->columns(3),

                Section::make('Daftar Produk yang Diterima')
                    ->description('Input detail setiap item daging untuk pencatatan Batch & Expired Date.')
                    ->schema([
                        Repeater::make('details')
                            ->relationship() 
                            ->schema([
                                Select::make('product_id')
                                    ->relationship('product', 'name')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(3),
                                    
                                TextInput::make('batch_number')
                                    ->label('Nomor Batch/Lot')
                                    ->placeholder('Digenerate otomatis saat disimpan')
                                    ->readOnly() 
                                    ->columnSpan(2),
                                    
                                TextInput::make('qty_received')
                                    ->label('Berat (Kg)')
                                    ->numeric()
                                    ->inputMode('decimal')
                                    ->required()
                                    ->minValue(0.01)
                                    ->columnSpan(2),
                                    
                                DatePicker::make('expired_date')
                                    ->label('Tgl Kedaluwarsa')
                                    ->required()
                                    ->columnSpan(2),
                            ])
                            ->columns(9)
                            ->defaultItems(1)
                            ->addActionLabel('Tambah Baris Daging')
                            ->reorderableWithButtons(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_number')
                    ->label('No. Referensi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('contact.name')
                    ->label('Supplier')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('inbound_date')
                    ->label('Tgl Masuk')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('receivedBy.name')
                    ->label('Diterima Oleh')
                    ->sortable(),
            ])
            ->filters([
                // Tambahkan filter tanggal jika diperlukan nanti
            ])
            ->actions([
                // [BARU] Menambahkan tombol View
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

    // [BARU] Menambahkan Infolist untuk mempercantik tampilan View Detail
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Informasi Penerimaan')
                    ->schema([
                        TextEntry::make('contact.name')
                            ->label('Supplier'),
                        TextEntry::make('reference_number')
                            ->label('Nomor Penerimaan (Inbound ID)'),
                        TextEntry::make('inbound_date')
                            ->label('Tanggal Terima')
                            ->date(),
                        TextEntry::make('receivedBy.name')
                            ->label('Diterima Oleh'),
                    ])->columns(4),

                InfolistSection::make('Daftar Produk yang Diterima')
                    ->schema([
                        RepeatableEntry::make('details')
                            ->label('')
                            ->schema([
                                TextEntry::make('product.name')
                                    ->label('Nama Produk'),
                                TextEntry::make('batch_number')
                                    ->label('Nomor Batch/Lot'),
                                TextEntry::make('qty_received')
                                    ->label('Berat')
                                    ->suffix(' Kg'),
                                TextEntry::make('expired_date')
                                    ->label('Tgl Kedaluwarsa')
                                    ->date(),
                            ])->columns(4)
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
            'index' => Pages\ListInbounds::route('/'),
            'create' => Pages\CreateInbound::route('/create'),
            'edit' => Pages\EditInbound::route('/{record}/edit'),
        ];
    }
}