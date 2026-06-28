@extends('layouts.app')

@section('title', 'Transaksi Penjualan')
@section('header', 'Riwayat Kasir & Penjualan')

@section('content')
<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <!-- Toolbar: Search & Add Button -->
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Search Form -->
        <form action="{{ route('apoteker.penjualan.index') }}" method="GET" class="w-full md:w-1/3 relative">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari No. Transaksi / Nama Obat..." 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
            <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
        </form>

        <!-- Add Button -->
        <a href="{{ route('apoteker.penjualan.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium shadow-md shadow-blue-500/20 transition-all">
            <span class="mr-2">🛒</span> Input Transaksi Baru
        </a>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-medium">Tanggal</th>
                    <th class="px-6 py-4 font-medium">No. Transaksi</th>
                    <th class="px-6 py-4 font-medium">Rincian Obat (Jumlah)</th>
                    <th class="px-6 py-4 font-medium">Total Harga</th>
                    <th class="px-6 py-4 font-medium text-center">Aksi (Void)</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($penjualans as $penjualan)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-500">{{ \Carbon\Carbon::parse($penjualan->tanggal_penjualan)->format('d M Y') }}</td>
                    <td class="px-6 py-4 font-mono font-semibold text-blue-600 text-xs">{{ $penjualan->nomor_transaksi }}</td>
                    <td class="px-6 py-4">
                        @foreach($penjualan->detailPenjualans as $detail)
                            <p class="font-medium text-gray-800">
                                {{ $detail->obat->nama_obat ?? 'Obat Terhapus' }} 
                                <span class="text-xs text-gray-500 font-normal">({{ $detail->jumlah }} pcs)</span>
                            </p>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 flex items-center justify-center gap-2">
                        <!-- Void/Delete Button (Form) -->
                        <form action="{{ route('apoteker.penjualan.destroy', $penjualan->id) }}" method="POST" onsubmit="return confirm('Membatalkan transaksi akan mengembalikan stok obat secara otomatis. Anda yakin?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors text-xs font-medium">Batalkan / Void</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada riwayat penjualan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-gray-50">
        {{ $penjualans->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection