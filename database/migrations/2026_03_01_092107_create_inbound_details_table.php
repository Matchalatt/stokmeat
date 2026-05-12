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
        Schema::create('inbound_details', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel inbounds (Transaksi Utama)
            $table->foreignId('inbound_id')->constrained('inbounds')->cascadeOnDelete();
            
            // Relasi ke produk apa yang masuk
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            
            // Nomor batch/lot yang dimasukkan oleh Staf Gudang
            // (Tidak menggunakan unique() di sini karena bisa saja supplier salah kirim 
            // dan mengirim batch yang sama di 2 baris terpisah, namun ini akan digabung 
            // nanti oleh Observer di tabel product_batches)
            $table->string('batch_number');
            
            // Jumlah barang masuk (menggunakan desimal untuk akurasi daging/berat)
            $table->decimal('qty_received', 10, 2);
            
            // Tanggal kedaluwarsa dari lot/batch tersebut
            $table->date('expired_date');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inbound_details');
    }
};