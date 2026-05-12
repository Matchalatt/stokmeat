<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 
        'sku', 
        'name', 
        'type', 
        'buy_price', 
        'sell_price', 
        'min_stock', 
        'unit'
    ];

    /**
     * Relasi ke Kategori Produk
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Batch/Lot Produk
     * Sangat krusial untuk melacak stok berdasarkan Expired Date
     */
    public function productBatches(): HasMany
    {
        return $this->hasMany(ProductBatch::class);
    }

    /**
     * LOGIKA INTI FIFO: Memotong stok dari batch terlama
     * Fungsi ini akan dipanggil oleh modul Outbound (Penjualan)
     */
    public function reduceStockFIFO($requestedQty)
    {
        // 1. Ambil semua batch yang aktif, punya stok, dan urutkan dari yang paling dekat expired-nya
        $batches = $this->productBatches()
            ->where('is_active', true)
            ->where('current_qty', '>', 0)
            ->orderBy('expired_date', 'asc') // FIFO logic
            ->get();

        $remainingToReduce = $requestedQty;
        $deductedData = [];

        foreach ($batches as $batch) {
            if ($remainingToReduce <= 0) break;

            // Tentukan berapa yang bisa diambil dari batch ini
            $takeFromThisBatch = min($batch->current_qty, $remainingToReduce);
            
            // Simpan info untuk record di tabel outbound_details
            $deductedData[] = [
                'product_batch_id' => $batch->id,
                'qty' => $takeFromThisBatch
            ];

            // Update stok batch di database
            $batch->current_qty -= $takeFromThisBatch;
            
            // Jika stok habis, nonaktifkan batch ini
            if ($batch->current_qty <= 0) {
                $batch->is_active = false;
            }
            
            $batch->save();

            $remainingToReduce -= $takeFromThisBatch;
        }

        // 2. Jika setelah berkeliling batch stok masih kurang, lempar error
        if ($remainingToReduce > 0) {
            throw new \Exception("Stok {$this->name} tidak mencukupi! Kurang " . number_format($remainingToReduce, 2) . " {$this->unit}.");
        }

        return $deductedData;
    }
}