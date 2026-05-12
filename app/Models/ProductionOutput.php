<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionOutput extends Model
{
    protected $guarded = [];

    // Relasi balik ke header Produksi
    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class);
    }

    // Relasi ke Master Data Produk (Daging Slice)
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
