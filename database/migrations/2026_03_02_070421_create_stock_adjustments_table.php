<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_batch_id')->constrained('product_batches')->cascadeOnDelete();
            $table->date('adjustment_date');
            
            $table->decimal('qty_system', 10, 2)->comment('Stok tercatat di sistem sebelum opname');
            $table->decimal('qty_actual', 10, 2)->comment('Stok fisik asli setelah ditimbang');
            $table->decimal('difference', 10, 2)->comment('Selisih (Aktual - Sistem)');
            
            $table->string('reason')->comment('Alasan selisih (contoh: damaged, lost, shrinkage)');
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
