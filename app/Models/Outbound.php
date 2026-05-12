<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Outbound extends Model
{
    // Mengizinkan kolom-kolom ini diisi secara massal oleh Filament
    protected $fillable = [
        'contact_id',
        'reference_number',
        'outbound_date',
        'processed_by',
    ];

    // Relasi ke Customer (Ini yang memicu error 500 tadi)
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    // Relasi ke User (Staf/Admin Sales) untuk ditampilkan di tabel
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Relasi ke Detail Pesanan (OutboundDetail)
    public function details(): HasMany
    {
        return $this->hasMany(OutboundDetail::class, 'outbound_id');
    }
}