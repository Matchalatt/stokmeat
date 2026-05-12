<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->cascadeOnDelete();
            
            // Output Barang Jadi (Daging Slice)
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('qty_produced', 10, 2)->comment('Jumlah daging slice yang dihasilkan (Kg)');
            $table->date('expired_date')->comment('Tanggal kedaluwarsa untuk daging slice ini');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_outputs');
    }
};