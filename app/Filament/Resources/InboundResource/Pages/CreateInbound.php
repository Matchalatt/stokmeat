<?php

namespace App\Filament\Resources\InboundResource\Pages;

use App\Filament\Resources\InboundResource;
use Filament\Resources\Pages\CreateRecord;
use Carbon\Carbon;
use App\Models\Contact; // Import model Contact karena supplier diambil dari sini

class CreateInbound extends CreateRecord
{
    protected static string $resource = InboundResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tanggalTerima = Carbon::parse($data['inbound_date'])->format('ymd');
        
        $supplier = Contact::find($data['contact_id']); 
        $singkatanSupplier = $supplier ? strtoupper(substr($supplier->name, 0, 4)) : 'SUPP';

        // KUNCI PERBAIKAN: Gunakan $this->data untuk mengupdate state form secara langsung
        if (isset($this->data['details'])) {
            $urut = 1;
            
            foreach ($this->data['details'] as $key => $detail) {
                $nomorUrut = str_pad($urut, 2, '0', STR_PAD_LEFT);
                
                // Suntikkan nomor langsung ke memori form Livewire Filament
                $this->data['details'][$key]['batch_number'] = "LOT-{$tanggalTerima}-{$singkatanSupplier}-{$nomorUrut}";
                
                $urut++; 
            }
        }

        return $data; // Kembalikan $data asli untuk record Inbound utama
    }
}