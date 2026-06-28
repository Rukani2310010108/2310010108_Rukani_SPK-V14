<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Obat</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h2>TASKFLOW INVENTORY</h2>
        <p>Laporan Master Data Obat</p>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Kode</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th class="text-right">Harga Beli</th>
                <th class="text-right">Harga Jual</th>
                <th class="text-center">Stok</th>
                <th class="text-center">Expired</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $index => $obat)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $obat->kode_obat }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kategori }}</td>
                <td class="text-right">Rp {{ number_format($obat->harga_beli, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                <td class="text-center">{{ $obat->stok_saat_ini }}</td>
                <td class="text-center">{{ $obat->tanggal_kadaluarsa->format('d/m/Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data obat pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>