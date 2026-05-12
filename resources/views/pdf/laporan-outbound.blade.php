<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Keluar (Outbound)</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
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
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN REKAP BARANG KELUAR (OUTBOUND)</h2>
        <h4>Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">No. Invoice</th>
                <th width="20%">Pelanggan</th>
                <th width="40%">Detail Daging Keluar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($outbounds as $index => $outbound)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($outbound->outbound_date)->format('d/m/Y') }}</td>
                    <td>{{ $outbound->reference_number }}</td>
                    <td>{{ $outbound->contact->name ?? '-' }}</td>
                    <td>
                        <ul style="margin: 0; padding-left: 15px;">
                            @foreach($outbound->details as $detail)
                                <li>
                                    {{ $detail->productBatch->product->name ?? 'Produk Dihapus' }} 
                                    (<b>{{ number_format($detail->qty_sold, 2, ',', '.') }} Kg</b>)
                                </li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        
        <tfoot>
            @if($outbounds->isNotEmpty())
                <tr>
                    <th colspan="4" class="text-right" style="padding-right: 15px;">TOTAL KESELURUHAN BERAT KELUAR:</th>
                    <th>
                        @php
                            $totalKeseluruhan = $outbounds->sum(function($outbound) {
                                return $outbound->details->sum('qty_sold');
                            });
                        @endphp
                        {{ number_format($totalKeseluruhan, 2, ',', '.') }} Kg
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