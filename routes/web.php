<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Inbound;
use App\Models\Outbound;
use App\Models\Production;
use Barryvdh\DomPDF\Facade\Pdf;

// Route bawaan untuk mengarahkan halaman depan langsung ke form login Filament
Route::get('/', function () {
    return redirect('/admin/login');
});

// [BARU] Route khusus untuk meng-generate dan menampilkan pratinjau (preview) PDF
Route::get('/laporan/inbound/pdf', function (Request $request) {
    // 1. Ambil parameter tanggal dari URL yang dikirim oleh form Filament
    $startDate = Carbon::parse($request->start_date)->startOfDay();
    $endDate = Carbon::parse($request->end_date)->endOfDay();

    // 2. Query data barang masuk beserta relasinya agar data lengkap
    $inbounds = Inbound::with(['contact', 'receivedBy', 'details.product'])
        ->whereBetween('inbound_date', [$startDate, $endDate])
        ->orderBy('inbound_date', 'asc')
        ->get();

    // 3. Load view blade yang sudah kita buat sebelumnya dan berikan datanya
    $pdf = Pdf::loadView('pdf.laporan-inbound', [
        'inbounds' => $inbounds,
        'startDate' => $startDate,
        'endDate' => $endDate,
    ]);

    // 4. Siapkan nama file standar jika user memutuskan untuk mengunduhnya dari pratinjau
    $namaFile = 'Laporan-Inbound-' . $startDate->format('Ymd') . '-sd-' . $endDate->format('Ymd') . '.pdf';

    // 5. Gunakan stream() untuk memaksa browser membuka PDF secara langsung (Preview Mode)
    return $pdf->stream($namaFile);
    
})->name('laporan.inbound.pdf')->middleware(['web', 'auth']); 
// Middleware 'auth' memastikan hanya user yang sudah login yang bisa mengakses route PDF ini

// Route untuk laporan Outbound
Route::get('/laporan/outbound/pdf', function (Request $request) {
    // 1. Ambil parameter tanggal
    $startDate = Carbon::parse($request->start_date)->startOfDay();
    $endDate = Carbon::parse($request->end_date)->endOfDay();

    // 2. Query data barang keluar beserta relasinya
    // Menggunakan relasi details.productBatch.product berdasarkan struktur di Infolist Outbound
    $outbounds = Outbound::with(['contact', 'processedBy', 'details.productBatch.product'])
        ->whereBetween('outbound_date', [$startDate, $endDate])
        ->orderBy('outbound_date', 'asc')
        ->get();

    // 3. Load view blade
    $pdf = Pdf::loadView('pdf.laporan-outbound', [
        'outbounds' => $outbounds,
        'startDate' => $startDate,
        'endDate'   => $endDate,
    ]);

    // 4. Nama file standar saat preview
    $namaFile = 'Laporan-Outbound-' . $startDate->format('Ymd') . '-sd-' . $endDate->format('Ymd') . '.pdf';

    // 5. Stream PDF ke browser
    return $pdf->stream($namaFile);
    
})->name('laporan.outbound.pdf')->middleware(['web', 'auth']);

Route::get('/laporan/production/pdf', function (Request $request) {
    // 1. Ambil parameter tanggal
    $startDate = Carbon::parse($request->start_date)->startOfDay();
    $endDate = Carbon::parse($request->end_date)->endOfDay();

    // 2. Query data produksi beserta relasinya (Input & Output)
    $productions = Production::with(['inputBatch.product', 'productionOutputs.product'])
        ->whereBetween('production_date', [$startDate, $endDate])
        ->orderBy('production_date', 'asc')
        ->get();

    // 3. Load view blade
    $pdf = Pdf::loadView('pdf.laporan-production', [
        'productions' => $productions,
        'startDate'   => $startDate,
        'endDate'     => $endDate,
    ]);

    // 4. Nama file standar saat preview
    $namaFile = 'Laporan-Produksi-' . $startDate->format('Ymd') . '-sd-' . $endDate->format('Ymd') . '.pdf';

    // 5. Stream PDF ke browser
    return $pdf->stream($namaFile);
    
})->name('laporan.production.pdf')->middleware(['web', 'auth']);