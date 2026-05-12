<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Production extends Model
{
    protected $guarded = [];

    // Relasi ke tabel batch daging utuh (Bahan Baku)
    public function inputBatch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'input_product_batch_id');
    }

    // Relasi ke hasil produksi (Detail/Repeater)
    public function productionOutputs(): HasMany
    {
        return $this->hasMany(ProductionOutput::class);
    }
}
