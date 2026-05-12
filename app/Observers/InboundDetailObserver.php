<?php

namespace App\Observers;

use App\Models\InboundDetail;
use App\Models\ProductBatch;

class InboundDetailObserver
{
    /**
     * Handle the InboundDetail "created" event.
     */
    public function created(InboundDetail $inboundDetail): void
    {
        // Cari apakah batch dengan nomor dan produk yang sama sudah ada (opsional, tergantung kebijakan gudang)
        // Biasanya untuk barang masuk dari supplier, selalu dibuat batch baru.
        
        $batch = ProductBatch::firstOrNew([
            'product_id' => $inboundDetail->product_id,
            'batch_number' => $inboundDetail->batch_number,
        ]);

        // Jika batch sudah ada, tambah qty. Jika baru, set qty.
        $batch->current_qty = ($batch->current_qty ?? 0) + $inboundDetail->qty_received;
        
        // Update data penting lainnya
        $batch->expired_date = $inboundDetail->expired_date;
        $batch->is_active = true;
        
        $batch->save();
    }
}