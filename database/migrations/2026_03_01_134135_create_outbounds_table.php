<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('outbounds', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel contacts (sebagai Customer)
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            
            // Nomor referensi transaksi (Misal: INV-20260301-001)
            $table->string('reference_number')->unique();
            
            // Tanggal barang keluar/penjualan
            $table->date('outbound_date');
            
            // Relasi ke tabel users untuk mencatat siapa yang memproses transaksi
            $table->foreignId('processed_by')->constrained('users')->cascadeOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outbounds');
    }
};