<?php

namespace App\Observers;

use App\Models\ProductionOutput;
use App\Models\ProductBatch;
use Illuminate\Support\Str;

class ProductionOutputObserver
{
    /**
     * Handle the ProductionOutput "created" event.
     */
    public function created(ProductionOutput $productionOutput): void
    {
        // Generate nomor batch unik untuk hasil potongan (Contoh: SL-2405-A1B2)
        $batchNumber = 'SL-' . date('ym') . '-' . strtoupper(Str::random(4));

        // Buat record batch baru di tabel product_batches untuk barang jadi ini
        ProductBatch::create([
            'product_id' => $productionOutput->product_id,
            'batch_number' => $batchNumber,
            'expired_date' => $productionOutput->expired_date,
            'initial_qty' => $productionOutput->qty_produced,
            'current_qty' => $productionOutput->qty_produced, // Saat baru dibuat, sisa = awal
            'status' => 'active',
        ]);
    }
}