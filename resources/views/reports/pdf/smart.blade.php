<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hasil SPK SMART</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #4338ca; }
        .header p { margin: 5px 0 0 0; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #d1d5db; padding: 7px; text-align: left; }
        th { background-color: #f3f4f6; color: #374151; font-size: 10px; text-transform: uppercase; }
        .text-center { text-align: center; }
        .highlight-rank { background-color: #fef3c7; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>TASKFLOW INVENTORY</h2>
        <p>Laporan Rekomendasi Restok Obat (Metode SMART)</p>
        <p>Tanggal Cetak: {{ $tanggalCetak }}</p>
    </div>

    <p style="font-size: 10px; color: #4b5563;">* Obat yang menduduki peringkat teratas (Rank 1, 2, dst) adalah obat yang paling diprioritaskan untuk direstok.</p>

    <table>
        <thead>
            <tr>
                <th class="text-center">Rank</th>
                <th>Kode Obat</th>
                <th>Nama Obat</th>
                <th class="text-center">Nilai Akhir (Vi)</th>
                <th class="text-center">Sisa Stok (C2)</th>
                <th class="text-center">Frekuensi Jual (C1)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($alternatives as $alt)
            <tr class="{{ $alt->rank <= 3 ? 'highlight-rank' : '' }}">
                <td class="text-center">{{ $alt->rank }}</td>
                <td>{{ $alt->obat->kode_obat }}</td>
                <td>{{ $alt->obat->nama_obat }}</td>
                <td class="text-center">{{ number_format($alt->nilai_akhir, 4) }}</td>
                <td class="text-center">{{ $alt->raw_values['C2'] ?? 0 }}</td>
                <td class="text-center">{{ $alt->raw_values['C1'] ?? 0 }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Data analisis SMART kosong.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>