<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #4338ca; }
        .header p { margin: 5px 0 0 0; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; color: #374151; font-size: 11px; text-transform: uppercase; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #eef2ff; }
    </style>
</head>
<body>
    <div class="header">
        <h2>TASKFLOW INVENTORY</h2>
        <p>Rekapitulasi Transaksi Penjualan Obat</p>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <th>No. Transaksi</th>
                <th>Obat Terjual (Qty)</th>
                <th>Apoteker</th>
                <th class="text-right">Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse($penjualans as $index => $trx)
                @php $grandTotal += $trx->total_harga; @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($trx->tanggal_penjualan)->format('d/m/Y') }}</td>
                <td>{{ $trx->nomor_transaksi }}</td>
                <td>
                    @foreach($trx->detailPenjualans as $detail)
                        {{ $detail->obat->nama_obat ?? 'Terhapus' }} ({{ $detail->jumlah }}x)<br>
                    @endforeach
                </td>
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada transaksi penjualan pada periode ini.</td>
            </tr>
            @endforelse
            @if($penjualans->count() > 0)
            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PENDAPATAN</td>
                <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
            @endif
        </tbody>
    </table>
</body>
</html>