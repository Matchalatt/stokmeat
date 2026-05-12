<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\ProductBatch;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StockOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Semua varian daging')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('info'),
                
            Stat::make('Stok Kritis', Product::whereRaw('id IN (SELECT product_id FROM product_batches GROUP BY product_id HAVING SUM(current_qty) <= min_stock)')->count())
                ->description('Barang di bawah stok minimum')
                ->color('danger'),

            Stat::make('Hampir Kedaluwarsa', ProductBatch::where('is_active', true)
                ->where('expired_date', '<=', now()->addDays(30))
                ->count())
                ->description('Expired dalam 30 hari ke depan')
                ->color('warning'),
        ];
    }
}