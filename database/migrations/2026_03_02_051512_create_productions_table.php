<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->date('production_date');
            
            // Input Bahan Baku (Daging Utuh)
            // Asumsi kamu sudah punya tabel product_batches untuk lot daging utuhnya
            $table->foreignId('input_product_batch_id')->constrained('product_batches')->cascadeOnDelete();
            $table->decimal('qty_used', 10, 2)->comment('Jumlah daging utuh yang dipakai (Kg)');
            
            $table->decimal('waste_kg', 10, 2)->default(0)->comment('Sisa lemak/susut (Kg)');
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};