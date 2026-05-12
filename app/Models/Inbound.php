<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inbound extends Model
{
    // Pastikan kolom ini sesuai dengan migrasi terakhirmu
    protected $fillable = [
        'contact_id', 
        'reference_number', 
        'inbound_date', 
        'received_by'
    ];

    /**
     * Relasi ke Supplier (Tabel Contacts)
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }

    /**
     * Relasi ke Staf Penerima (Tabel Users)
     */
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    /**
     * Relasi ke Detail Barang (Tabel InboundDetails)
     * Ini yang dibutuhkan oleh Repeater di Filament
     */
    public function details(): HasMany
    {
        return $this->hasMany(InboundDetail::class);
    }
}