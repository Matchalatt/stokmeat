<?php

namespace App\Filament\Resources\OutboundResource\Pages;

use App\Filament\Resources\OutboundResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use App\Models\OutboundDetail;
use App\Models\Product;
use App\Models\ProductBatch; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // Tambahkan Facade Auth
use Exception;
use Filament\Notifications\Notification;

class CreateOutbound extends CreateRecord
{
    protected static string $resource = OutboundResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        DB::beginTransaction();

        try {
            // --- PEMBARUAN: Logika Penomoran Urut Otomatis (Aman dari Race Condition) ---
            $prefix = 'OUT';
            $dateStr = date('Ymd');
            
            // Mencari record terakhir hari ini dan mengunci baris (Pessimistic Locking)
            // agar mencegah bentrok jika diakses bersamaan
            $lastRecord = static::getModel()::where('reference_number', 'like', "{$prefix}-{$dateStr}-%")
                ->lockForUpdate() 
                ->orderBy('reference_number', 'desc')
                ->first();

            if ($lastRecord) {
                // Mengambil 4 digit terakhir dari nomor seri sebelumnya, lalu ditambah 1
                $lastSequence = (int) substr($lastRecord->reference_number, -4);
                $nextSequence = $lastSequence + 1;
            } else {
                // Jika belum ada transaksi di hari tersebut
                $nextSequence = 1;
            }

            // Memformat angka menjadi 4 digit (contoh: 0001)
            $newReferenceNumber = "{$prefix}-{$dateStr}-" . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);
            // --------------------------------------------------------------------------

            // 1. Simpan data utama ke tabel outbounds
            $outbound = static::getModel()::create([
                'contact_id' => $data['contact_id'],
                // Gunakan nomor urut yang baru digenerate secara aman
                'reference_number' => $newReferenceNumber, 
                'outbound_date' => $data['outbound_date'],
                // Gunakan Facade Auth di sini agar terbaca oleh Intelephense
                'processed_by' => $data['processed_by'] ?? Auth::id(),
            ]);

            // 2. Jalankan Logika FIFO
            if (isset($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $item) {
                    $productId = $item['product_id'];
                    $qtyNeeded = (float) $item['qty'];
                    $qtyRemaining = $qtyNeeded;

                    $batches = ProductBatch::where('product_id', $productId)
                        ->where('current_qty', '>', 0)
                        ->orderBy('expired_date', 'asc')
                        ->lockForUpdate() 
                        ->get();

                    foreach ($batches as $batch) {
                        if ($qtyRemaining <= 0) break;

                        $qtyToTake = min($batch->current_qty, $qtyRemaining);
                        
                        $batch->current_qty -= $qtyToTake;
                        $batch->save();

                        // SINKRONISASI DATABASE: Sesuaikan dengan nama kolom yang ada
                        OutboundDetail::create([
                            'outbound_id' => $outbound->id,
                            'product_batch_id' => $batch->id,
                            'qty_sold' => $qtyToTake, // Di DB namanya qty_sold
                        ]);

                        $qtyRemaining -= $qtyToTake;
                    }

                    if ($qtyRemaining > 0) {
                        $productName = Product::find($productId)->name ?? 'Produk';
                        throw new Exception("Stok {$productName} tidak mencukupi! Masih kurang {$qtyRemaining} Kg lagi.");
                    }
                }
            }

            DB::commit();
            return $outbound;

        } catch (Exception $e) {
            DB::rollBack();
            
            Notification::make()
                ->danger()
                ->title('Pesanan Gagal Diproses')
                ->body($e->getMessage())
                ->persistent()
                ->send();
                
            $this->halt(); 

            // Return dummy model untuk membungkam error "Not all paths return a value" di VS Code
            return new (static::getModel())();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}