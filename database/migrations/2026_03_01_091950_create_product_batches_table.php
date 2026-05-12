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
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel products
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            
            // Nomor batch/lot harus unik agar tidak ada duplikasi data masuk
            $table->string('batch_number')->unique();
            
            // Menggunakan decimal (10 digit total, 2 di belakang koma) 
            // sangat penting karena daging ditimbang dalam satuan Kg/Gram, bukan angka bulat (integer).
            $table->decimal('current_qty', 10, 2)->default(0);
            
            // Tanggal kedaluwarsa untuk keperluan sortir FIFO
            $table->date('expired_date');
            
            // Penanda apakah batch ini masih ada stoknya atau sudah habis
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};