@extends('layouts.app')

@section('title', 'Monitoring Min-Max')
@section('header', 'Analisis Stok Min-Max')

@section('content')
<!-- Alert Notifikasi Jika Ada Stok Kritis -->
@if($totalKritis > 0)
<div class="mb-6 p-5 bg-red-50 border border-red-200 rounded-2xl flex items-center justify-between shadow-sm">
    <div class="flex items-center">
        <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center text-red-600 text-xl mr-4 shadow-inner">
            ⚠️
        </div>
        <div>
            <h3 class="font-bold text-red-800 text-lg">Peringatan Stok Kritis!</h3>
            <p class="text-sm text-red-600 mt-0.5">Terdapat <strong>{{ $totalKritis }}</strong> obat yang stok fisiknya berada di bawah batas Minimum (Berdasarkan analisis historis 30 hari).</p>
        </div>
    </div>
    <a href="#tabel-minmax" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-xl shadow-md transition-colors">Lihat Detail</a>
</div>
@endif

<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden" id="tabel-minmax">
    <!-- Header Tabel -->
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-white to-blue-50/30">
        <div>
            <h3 class="font-bold text-gray-800">Tabel Analisis Min-Max</h3>
            <p class="text-xs text-gray-500 mt-1">Algoritma menghitung Average Usage harian dan Safety Stock secara real-time.</p>
        </div>
        
        <form action="{{ route('minmax.index') }}" method="GET" class="w-full md:w-1/3 relative">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari obat..." 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
        </form>
    </div>

    <!-- Data Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-medium">Obat</th>
                    <th class="px-6 py-4 font-medium text-center">Avg Usage<br><span class="text-[10px] text-gray-400 normal-case">(per hari)</span></th>
                    <th class="px-6 py-4 font-medium text-center">Lead Time</th>
                    <th class="px-6 py-4 font-medium text-center">Safety Stock</th>
                    <th class="px-6 py-4 font-medium text-center bg-blue-50/50">Minimum<br>Stock</th>
                    <th class="px-6 py-4 font-medium text-center bg-purple-50/50">Maximum<br>Stock</th>
                    <th class="px-6 py-4 font-medium text-center border-l border-gray-100">Stok<br>Gudang</th>
                    <th class="px-6 py-4 font-medium text-center">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($dataMinMax as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $item->nama_obat }}</p>
                        <p class="text-xs font-mono text-gray-400">{{ $item->kode_obat }}</p>
                    </td>
                    <td class="px-6 py-4 text-center font-semibold text-gray-600">{{ $item->average_usage }}</td>
                    <td class="px-6 py-4 text-center text-gray-500">{{ $item->lead_time }} hari</td>
                    <td class="px-6 py-4 text-center text-gray-500">{{ $item->safety_stock }}</td>
                    <td class="px-6 py-4 text-center font-bold text-blue-700 bg-blue-50/30">{{ $item->minimum_stock }}</td>
                    <td class="px-6 py-4 text-center font-bold text-purple-700 bg-purple-50/30">{{ $item->maximum_stock }}</td>
                    
                    <td class="px-6 py-4 text-center border-l border-gray-100">
                        <span class="px-3 py-1 rounded-lg text-sm font-bold 
                            {{ $item->is_kritis ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $item->stok_saat_ini }}
                        </span>
                    </td>
                    
                    <td class="px-6 py-4 text-center">
                        @if($item->is_kritis)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span> Restok
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aman
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-400">Tidak ada data analisis.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-6 border-t border-gray-50">
        {{ $dataMinMax->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection