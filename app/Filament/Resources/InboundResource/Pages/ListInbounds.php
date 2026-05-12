<?php

namespace App\Filament\Resources\InboundResource\Pages;

use App\Filament\Resources\InboundResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Pages\ListRecords;

class ListInbounds extends ListRecords
{
    protected static string $resource = InboundResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak_laporan')
                ->label('Cetak Laporan PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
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
                ->modalHeading('Cetak Rekap Barang Masuk')
                ->modalDescription('Pilih rentang tanggal untuk mencetak laporan inbound.')
                ->modalSubmitActionLabel('Lihat PDF')
                ->action(function (array $data) {
                    // Cukup lakukan redirect ke Route yang kita buat di web.php
                    // sambil mengirimkan parameter start_date dan end_date.
                    // Ini dilakukan agar browser bisa memprosesnya sebagai halaman baru (pratinjau)
                    // dan mencegah Livewire memaksa unduhan (download).
                    return redirect()->route('laporan.inbound.pdf', [
                        'start_date' => $data['start_date'],
                        'end_date'   => $data['end_date'],
                    ]);
                }),
                
            Actions\CreateAction::make(),
        ];
    }
}