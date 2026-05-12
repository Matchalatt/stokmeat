<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutboundDetail extends Model
{
    // Sesuaikan fillable dengan database
    protected $fillable = [
        'outbound_id',
        'product_batch_id',
        'qty_sold',
    ];

    public function outbound(): BelongsTo
    {
        return $this->belongsTo(Outbound::class, 'outbound_id');
    }

    // Ubah relasi dari Product ke ProductBatch (sesuai foreign key di DB)
    public function productBatch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}