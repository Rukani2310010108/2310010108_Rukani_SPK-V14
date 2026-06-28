@extends('layouts.app')

@section('title', 'Monitoring Kadaluarsa')
@section('header', 'Analisis Umur Simpan (Expired Date)')

@section('content')
<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="p-6 bg-white border border-red-100 rounded-2xl shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 bg-red-50 rounded-bl-full -mr-4 -mt-4"></div>
        <h3 class="text-gray-500 text-sm font-medium mb-1">Status Kritis (≤ 7 Hari)</h3>
        <p class="text-3xl font-bold text-red-600">{{ $summary->kritis }}</p>
    </div>
    <div class="p-6 bg-white border border-orange-100 rounded-2xl shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 bg-orange-50 rounded-bl-full -mr-4 -mt-4"></div>
        <h3 class="text-gray-500 text-sm font-medium mb-1">Hampir Expired (≤ 30 Hari)</h3>
        <p class="text-3xl font-bold text-orange-500">{{ $summary->hampir_kadaluarsa }}</p>
    </div>
    <div class="p-6 bg-white border border-green-100 rounded-2xl shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 bg-green-50 rounded-bl-full -mr-4 -mt-4"></div>
        <h3 class="text-gray-500 text-sm font-medium mb-1">Kondisi Aman (> 30 Hari)</h3>
        <p class="text-3xl font-bold text-green-500">{{ $summary->aman }}</p>
    </div>
</div>

<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-white to-orange-50/30">
        <h3 class="font-bold text-gray-800">Daftar Kadaluarsa Obat</h3>
        
        <form action="{{ route('kadaluarsa.index') }}" method="GET" class="w-full md:w-1/3 relative">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari obat atau status..." 
                class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
            <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-medium">Obat</th>
                    <th class="px-6 py-4 font-medium">Sisa Stok</th>
                    <th class="px-6 py-4 font-medium text-center">Tanggal Expired</th>
                    <th class="px-6 py-4 font-medium text-center">Sisa Hari</th>
                    <th class="px-6 py-4 font-medium text-center">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($dataKadaluarsa as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $item->nama_obat }}</p>
                        <p class="text-xs font-mono text-gray-400">{{ $item->kode_obat }}</p>
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-600">{{ $item->stok }}</td>
                    <td class="px-6 py-4 text-center font-semibold 
                        {{ $item->status == 'Kritis' ? 'text-red-600' : ($item->status == 'Hampir Kadaluarsa' ? 'text-orange-500' : 'text-gray-600') }}">
                        {{ $item->tanggal_kadaluarsa->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->sisa_hari < 0)
                            <span class="text-red-600 font-bold">Terlewat {{ abs($item->sisa_hari) }} Hari</span>
                        @else
                            <span class="font-bold text-gray-700">{{ $item->sisa_hari }} Hari</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($item->status == 'Kritis')
                            <span class="px-3 py-1 rounded-lg text-xs font-bold bg-red-100 text-red-700 border border-red-200">Kritis</span>
                        @elseif($item->status == 'Hampir Kadaluarsa')
                            <span class="px-3 py-1 rounded-lg text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">Hampir Kadaluarsa</span>
                        @else
                            <span class="px-3 py-1 rounded-lg text-xs font-bold bg-green-100 text-green-700 border border-green-200">Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">Tidak ada data obat ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-50">
        {{ $dataKadaluarsa->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection