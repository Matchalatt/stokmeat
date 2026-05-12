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
        Schema::create('inbounds', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel business_partners (Supplier)
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            
            // Nomor referensi seperti Nomor Surat Jalan atau Invoice dari Supplier
            $table->string('reference_number')->unique();
            
            // Tanggal barang diterima di gudang
            $table->date('inbound_date');
            
            // Relasi ke tabel users untuk mencatat Staf Gudang mana yang login dan menerima barang
            $table->foreignId('received_by')->constrained('users')->cascadeOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inbounds');
    }
};