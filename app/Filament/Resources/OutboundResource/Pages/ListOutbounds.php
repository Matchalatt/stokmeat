<?php

namespace App\Filament\Resources\OutboundResource\Pages;

use App\Filament\Resources\OutboundResource;
use Filament\Actions;
use Filament\Actions\Action; // Tambahkan ini
use Filament\Forms\Components\DatePicker; // Tambahkan ini
use Filament\Resources\Pages\ListRecords;

class ListOutbounds extends ListRecords
{
    protected static string $resource = OutboundResource::class;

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
                ->modalHeading('Cetak Rekap Barang Keluar')
                ->modalDescription('Pilih rentang tanggal untuk mencetak laporan outbound.')
                ->modalSubmitActionLabel('Lihat PDF')
                ->action(function (array $data) {
                    return redirect()->route('laporan.outbound.pdf', [
                        'start_date' => $data['start_date'],
                        'end_date'   => $data['end_date'],
                    ]);
                }),

            Actions\CreateAction::make(),
        ];
    }
}