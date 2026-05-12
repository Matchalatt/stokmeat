<?php

namespace App\Filament\Resources\ProductionResource\Pages;

use App\Filament\Resources\ProductionResource;
use App\Models\Production; // Tambahkan import model Production
use Carbon\Carbon; // Tambahkan import Carbon
use Filament\Resources\Pages\CreateRecord;

class CreateProduction extends CreateRecord
{
    protected static string $resource = ProductionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        
        $date = Carbon::now()->format('Ymd');
        
        // Hitung ulang jumlah data produksi hari ini langsung dari database
        $latestRecord = Production::whereDate('created_at', Carbon::today())->count();
        $sequence = str_pad($latestRecord + 1, 4, '0', STR_PAD_LEFT);
        
        // Timpa data reference_number bawaan dari form dengan urutan yang paling akurat
        $data['reference_number'] = 'PRD-' . $date . '-' . $sequence;

        return $data;
    }
}