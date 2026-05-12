<?php

namespace App\Observers;

use App\Models\StockAdjustment;
use App\Models\ProductBatch;

class StockAdjustmentObserver
{
    public function created(StockAdjustment $stockAdjustment): void
    {
        // Cari batch yang sedang di-opname
        $batch = ProductBatch::find($stockAdjustment->product_batch_id);

        if ($batch) {
            // Ubah stok saat ini (current_qty) menjadi stok aktual yang baru ditimbang
            $batch->current_qty = $stockAdjustment->qty_actual;
            
            // Simpan pembaruan stok ke database
            $batch->save();
        }
    }
}