<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produksi (Slicing)</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px; /* Sedikit lebih kecil agar data muat rapi */
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2, .header h4 {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px;
            text-align: left;
            vertical-align: top; /* Teks di atas agar rapi bila ada list */
        }
        th {
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-danger {
            color: #d9534f;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN REKAP PRODUKSI (SLICING)</h2>
        <h4>Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Tanggal</th>
                <th width="18%">No. Referensi</th>
                <th width="30%">Bahan Baku Dipakai & Waste</th>
                <th width="35%">Output Hasil Produksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productions as $index => $prd)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($prd->production_date)->format('d/m/Y') }}</td>
                    <td>
                        <b>{{ $prd->reference_number }}</b>
                        @if($prd->notes)
                            <br><small>Catatan: {{ $prd->notes }}</small>
                        @endif
                    </td>
                    <td>
                        <b>{{ $prd->inputBatch->product->name ?? 'Produk Dihapus' }}</b><br>
                        Lot: {{ $prd->inputBatch->batch_number ?? '-' }}<br>
                        Digunakan: <b>{{ number_format($prd->qty_used, 2, ',', '.') }} Kg</b><br>
                        <span class="text-danger">Waste/Susut: <b>{{ number_format($prd->waste_kg, 2, ',', '.') }} Kg</b></span>
                    </td>
                    <td>
                        <ul style="margin: 0; padding-left: 15px;">
                            @foreach($prd->productionOutputs as $output)
                                <li>
                                    {{ $output->product->name ?? 'Produk Dihapus' }} 
                                    (<b>{{ number_format($output->qty_produced, 2, ',', '.') }} Kg</b>)
                                </li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data produksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        
        <tfoot>
            @if($productions->isNotEmpty())
                <tr>
                    <th colspan="3" class="text-right" style="padding-right: 15px;">TOTAL KESELURUHAN:</th>
                    <th>
                        Input: {{ number_format($productions->sum('qty_used'), 2, ',', '.') }} Kg <br>
                        <span class="text-danger">Waste: {{ number_format($productions->sum('waste_kg'), 2, ',', '.') }} Kg</span>
                    </th>
                    <th>
                        @php
                            $totalOutput = $productions->sum(function($prd) {
                                return $prd->productionOutputs->sum('qty_produced');
                            });
                        @endphp
                        Output: {{ number_format($totalOutput, 2, ',', '.') }} Kg
                    </th>
                </tr>
            @endif
        </tfoot>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>

</body>
</html>