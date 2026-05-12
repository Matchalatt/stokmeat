<?php

namespace App\Filament\Resources\ProductionResource\Pages;

use App\Filament\Resources\ProductionResource;
use Filament\Actions;
use Filament\Actions\Action; // Tambahkan ini
use Filament\Forms\Components\DatePicker; // Tambahkan ini
use Filament\Resources\Pages\ListRecords;

class ListProductions extends ListRecords
{
    protected static string $resource = ProductionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak_laporan')
                ->label('Cetak Laporan PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('warning') // Pakai warna kuning/warning agar beda dari Inbound & Outbound
                ->form([
                    DatePicker::make('start_date')
                        ->label('Dari Tanggal')
                        ->required()
                        ->default(now()->startOfMonth()),
                    DatePicker::make('end_date')
                        ->label('Sampai Tanggal')
                        ->required()
                        ->default(now()),
                ])
                ->modalHeading('Cetak Rekap Produksi (Slicing)')
                ->modalDescription('Pilih rentang tanggal untuk mencetak laporan produksi.')
                ->modalSubmitActionLabel('Lihat PDF')
                ->action(function (array $data) {
                    return redirect()->route('laporan.production.pdf', [
                        'start_date' => $data['start_date'],
                        'end_date'   => $data['end_date'],
                    ]);
                }),

            Actions\CreateAction::make(),
        ];
    }
}