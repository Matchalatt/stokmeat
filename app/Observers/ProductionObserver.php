<?php

namespace App\Observers;

use App\Models\Production;
use App\Models\ProductBatch;

class ProductionObserver
{
    /**
     * Handle the Production "created" event.
     */
    public function created(Production $production): void
    {
        // Cari batch daging utuh yang dipilih di form
        $inputBatch = ProductBatch::find($production->input_product_batch_id);

        if ($inputBatch) {
            // Kurangi kuantitas stok saat ini dengan jumlah yang dipakai untuk produksi
            $inputBatch->current_qty -= $production->qty_used;

            // Mencegah minus dan otomatis ubah status jika daging utuh habis terpakai
            if ($inputBatch->current_qty <= 0) {
                $inputBatch->current_qty = 0;
                $inputBatch->status = 'empty'; 
            }

            $inputBatch->save();
        }
    }
}