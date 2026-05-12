<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustment extends Model
{
    protected $guarded = [];

    // Relasi ke tabel product_batches
    public function productBatch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class);
    }
}