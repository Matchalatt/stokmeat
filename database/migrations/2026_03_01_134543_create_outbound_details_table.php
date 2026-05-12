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
        Schema::create('outbound_details', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke header transaksi (Outbounds)
            $table->foreignId('outbound_id')->constrained('outbounds')->cascadeOnDelete();
            
            // Relasi ke Batch spesifik yang stoknya dikurangi (Kunci Logika FIFO)
            $table->foreignId('product_batch_id')->constrained('product_batches')->cascadeOnDelete();
            
            // Kuantitas yang terjual/keluar (menggunakan desimal untuk akurasi berat daging)
            $table->decimal('qty_sold', 10, 2);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outbound_details');
    }
};