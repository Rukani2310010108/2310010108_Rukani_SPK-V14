@extends('layouts.app')

@section('title', 'Analisis SPK SMART')
@section('header', 'Rekomendasi Restok Obat (Metode SMART)')

@section('content')
<div class="mb-6 p-6 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg shadow-blue-500/20 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-2">Sistem Pendukung Keputusan</h2>
        <p class="text-blue-100 text-sm md:w-2/3 leading-relaxed">
            Obat yang berada di peringkat teratas (Ranking 1 dan seterusnya) adalah obat yang <strong>paling diprioritaskan untuk segera direstok</strong> berdasarkan perhitungan nilai Utility dan Normalisasi Bobot dari 5 Kriteria.
        </p>
    </div>
</div>

<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden mb-8">
    <div class="p-6 border-b border-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-white to-purple-50/30">
        <h3 class="font-bold text-gray-800">Hasil Kalkulasi & Ranking (Prioritas Restok)</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-medium text-center">Rank</th>
                    <th class="px-6 py-4 font-medium">Nama Obat</th>
                    <th class="px-6 py-4 font-medium text-center">Nilai Akhir (Vi)</th>
                    <!-- Render Header Kriteria Dinamis -->
                    @foreach(['C1', 'C2', 'C3', 'C4', 'C5'] as $kode)
                        @if(isset($kriteria[$kode]))
                            <th class="px-6 py-4 font-medium text-center border-l border-gray-100">
                                {{ $kode }} <br>
                                <span class="text-[10px] text-gray-400 normal-case">{{ $kriteria[$kode]->nama }}</span>
                            </th>
                        @endif
                    @endforeach
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($paginatedData as $alt)
                <tr class="hover:bg-gray-50 transition-colors {{ $alt->rank <= 3 ? 'bg-yellow-50/30' : '' }}">
                    <td class="px-6 py-4 text-center">
                        @if($alt->rank == 1)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 font-bold text-sm">1</span>
                        @elseif($alt->rank == 2)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-700 font-bold text-sm">2</span>
                        @elseif($alt->rank == 3)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-100 text-orange-700 font-bold text-sm">3</span>
                        @else
                            <span class="font-bold text-gray-500">{{ $alt->rank }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $alt->obat->nama_obat }}</p>
                        <p class="text-xs font-mono text-gray-400">{{ $alt->obat->kode_obat }}</p>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-lg text-sm font-bold bg-purple-100 text-purple-700">
                            {{ number_format($alt->nilai_akhir, 4) }}
                        </span>
                    </td>
                    
                    <!-- Render Raw Values & Utilities -->
                    @foreach(['C1', 'C2', 'C3', 'C4', 'C5'] as $kode)
                        @if(isset($kriteria[$kode]))
                            <td class="px-6 py-4 text-center border-l border-gray-100">
                                <p class="font-semibold text-gray-700">{{ $alt->raw_values[$kode] }}</p>
                                <p class="text-[10px] text-blue-500 font-mono mt-0.5">U: {{ number_format($alt->utilities[$kode], 2) }}</p>
                            </td>
                        @endif
                    @endforeach
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-400">Data kriteria atau obat belum lengkap.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-50">
        {{ $paginatedData->links() }}
    </div>
</div>

<!-- Referensi Legend Kriteria -->
<div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
    <h4 class="text-sm font-bold text-gray-800 mb-4">Informasi Kriteria & Normalisasi Bobot</h4>
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        @foreach($kriteria as $kode => $k)
            <div class="p-4 rounded-xl border {{ $k->jenis == 'benefit' ? 'border-green-100 bg-green-50/30' : 'border-red-100 bg-red-50/30' }}">
                <div class="flex justify-between items-start mb-2">
                    <span class="font-bold text-gray-800 text-xs">{{ $kode }}</span>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $k->jenis == 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} uppercase">{{ $k->jenis }}</span>
                </div>
                <p class="text-sm font-medium text-gray-700 mb-1">{{ $k->nama }}</p>
                <p class="text-xs text-gray-500">Bobot: {{ $k->bobot_asli }} (Wj: {{ number_format($k->bobot_normalisasi, 3) }})</p>
            </div>
        @endforeach
    </div>
</div>
@endsection