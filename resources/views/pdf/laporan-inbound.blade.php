<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang Masuk (Inbound)</title>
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
        <h2>LAPORAN REKAP BARANG MASUK (INBOUND)</h2>
        <h4>Periode: {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">No. Referensi</th>
                <th width="20%">Supplier</th>
                <th width="40%">Detail Produk & Batch</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inbounds as $index => $inbound)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($inbound->inbound_date)->format('d/m/Y') }}</td>
                    <td>{{ $inbound->reference_number }}</td>
                    <td>{{ $inbound->contact->name ?? '-' }}</td>
                    <td>
                        <ul style="margin: 0; padding-left: 15px;">
                            @foreach($inbound->details as $detail)
                                <li>
                                    {{ $detail->product->name ?? 'Produk Dihapus' }} 
                                    (<b>{{ number_format($detail->qty_received, 2, ',', '.') }} Kg</b>) <br>
                                    <small>Lot: {{ $detail->batch_number }} | Exp: {{ \Carbon\Carbon::parse($detail->expired_date)->format('d/m/Y') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data penerimaan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        
        <tfoot>
            @if($inbounds->isNotEmpty())
                <tr>
                    <th colspan="4" class="text-right" style="padding-right: 15px;">TOTAL KESELURUHAN BERAT DITERIMA:</th>
                    <th>
                        @php
                            $totalKeseluruhan = $inbounds->sum(function($inbound) {
                                return $inbound->details->sum('qty_received');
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