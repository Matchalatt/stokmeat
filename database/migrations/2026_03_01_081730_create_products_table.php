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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel categories
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            
            $table->string('sku')->unique();
            $table->string('name');
            // Membedakan bahan baku (daging utuh) dan barang jadi (daging slice)
            $table->enum('type', ['raw_material', 'finished_good']); 
            $table->decimal('buy_price', 15, 2)->nullable();
            $table->decimal('sell_price', 15, 2)->nullable();
            $table->integer('min_stock')->default(0);
            $table->string('unit')->default('Kg'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
