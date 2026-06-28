@extends('layouts.app')

@section('title', 'Master Data Obat')
@section('header', 'Inventaris Obat')

@section('content')
<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.obats.index') }}" method="GET" class="w-full md:w-1/3 relative">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau kode obat..." 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
            <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
        </form>

        <a href="{{ route('admin.obats.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium shadow-md shadow-blue-500/20 transition-all">
            <span class="mr-2">➕</span> Tambah Obat
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-medium">Kode</th>
                    <th class="px-6 py-4 font-medium">Nama Obat</th>
                    <th class="px-6 py-4 font-medium">Harga Jual</th>
                    <th class="px-6 py-4 font-medium text-center">Stok</th>
                    <th class="px-6 py-4 font-medium text-center">Safety Stock</th>
                    <th class="px-6 py-4 font-medium text-center">Lead Time</th>
                    <th class="px-6 py-4 font-medium">Kadaluarsa</th>
                    <th class="px-6 py-4 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($obats as $obat)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-mono text-gray-500 text-xs">{{ $obat->kode_obat }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $obat->nama_obat }}</td>
                    <td class="px-6 py-4 text-gray-600">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2 py-1 rounded-lg text-xs font-bold {{ $obat->stok_saat_ini <= $obat->stok_minimal ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $obat->stok_saat_ini }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-500">{{ $obat->stok_minimal }}</td>
                    <td class="px-6 py-4 text-center text-gray-500">{{ $obat->lead_time }} Hari</td>
                    <td class="px-6 py-4 {{ $obat->tanggal_kadaluarsa <= now()->addDays(30) ? 'text-red-500 font-semibold' : 'text-gray-500' }}">
                        {{ $obat->tanggal_kadaluarsa->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 flex items-center justify-center gap-2">
                        <a href="{{ route('admin.obats.edit', $obat->id) }}" class="px-3 py-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors text-xs font-medium">Edit</a>
                        <form action="{{ route('admin.obats.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Hapus data obat ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors text-xs font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-400">Tidak ada data obat ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-50">
        {{ $obats->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection