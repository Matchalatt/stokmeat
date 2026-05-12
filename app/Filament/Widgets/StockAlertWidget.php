<?php

namespace App\Filament\Widgets;

use App\Models\ProductBatch;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class StockAlertWidget extends BaseWidget
{
    protected static ?string $heading = 'Peringatan Stok & Kedaluwarsa';
    
    // Membuat widget ini melebar penuh di dashboard
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // Mengambil batch yang aktif dan akan expired dalam 30 hari
                ProductBatch::query()
                    ->where('is_active', true)
                    ->where('current_qty', '>', 0)
                    ->where('expired_date', '<=', now()->addDays(30))
                    ->orderBy('expired_date', 'asc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Nama Produk Daging')
                    ->sortable(),
                Tables\Columns\TextColumn::make('batch_number')
                    ->label('No. Batch')
                    ->badge(),
                Tables\Columns\TextColumn::make('current_qty')
                    ->label('Sisa Stok (Kg)')
                    ->numeric(2),
                Tables\Columns\TextColumn::make('expired_date')
                    ->label('Tgl Kedaluwarsa')
                    ->date()
                    ->color(fn ($record) => $record->expired_date <= now() ? 'danger' : 'warning')
                    ->sortable(),
                Tables\Columns\TextColumn::make('days_until')
                    ->label('Sisa Hari')
                    // PEMBARUAN: Menambahkan (int) agar angka dibulatkan menjadi bilangan bulat tanpa desimal
                    ->state(fn ($record) => (int) now()->diffInDays($record->expired_date, false) . ' hari')
                    ->badge()
                    ->color(fn ($state) => (int) $state <= 0 ? 'danger' : 'warning'),
            ]);
    }
}