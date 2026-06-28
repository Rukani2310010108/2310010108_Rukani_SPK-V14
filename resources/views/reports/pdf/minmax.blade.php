<!DOCTYPE html>
<html>
<head>
    <title>Laporan Min-Max</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #4338ca; }
        .header p { margin: 5px 0 0 0; color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #d1d5db; padding: 7px; text-align: left; }
        th { background-color: #f3f4f6; color: #374151; font-size: 10px; text-transform: uppercase; }
        .text-center { text-align: center; }
        .status-restok { color: #dc2626; font-weight: bold; }
        .status-aman { color: #16a34a; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>TASKFLOW INVENTORY</h2>
        <p>Laporan Analisis Stok Min-Max</p>
        <p>Tanggal Cetak: {{ $tanggalCetak }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Kode</th>
                <th>Nama Obat</th>
                <th class="text-center">Avg Usage/Hari</th>
                <th class="text-center">Lead Time</th>
                <th class="text-center">Safety Stock</th>
                <th class="text-center">Min Stock</th>
                <th class="text-center">Max Stock</th>
                <th class="text-center">Stok Gudang</th>
                <th class="text-center">Status Keputusan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataMinMax as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_obat }}</td>
                <td>{{ $item->nama_obat }}</td>
                <td class="text-center">{{ $item->average_usage }}</td>
                <td class="text-center">{{ $item->lead_time }}</td>
                <td class="text-center">{{ $item->safety_stock }}</td>
                <td class="text-center">{{ $item->minimum_stock }}</td>
                <td class="text-center">{{ $item->maximum_stock }}</td>
                <td class="text-center"><strong>{{ $item->stok_saat_ini }}</strong></td>
                <td class="text-center">
                    @if($item->is_kritis)
                        <span class="status-restok">RESTOK</span>
                    @else
                        <span class="status-aman">AMAN</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center">Data kosong.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>