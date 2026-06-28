@extends('layouts.app')

@section('title', 'Kriteria SMART')
@section('header', 'Kelola Kriteria SPK')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="p-6 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg shadow-blue-500/20 text-white md:col-span-3 flex items-center">
        <div>
            <h3 class="font-bold text-lg mb-1">Metode SMART (Simple Multi-Attribute Rating Technique)</h3>
            <p class="text-blue-100 text-sm">Pastikan pengaturan bobot dan jenis kriteria (Benefit/Cost) sudah sesuai agar algoritma rekomendasi restok obat berjalan dengan akurat.</p>
        </div>
    </div>
    <div class="p-6 bg-white border border-gray-100 rounded-2xl shadow-sm text-center flex flex-col justify-center">
        <p class="text-sm text-gray-500 font-medium mb-1">Total Bobot Saat Ini</p>
        <p class="text-3xl font-bold {{ $totalBobot == 100 ? 'text-green-500' : 'text-orange-500' }}">
            {{ $totalBobot }}
        </p>
        @if($totalBobot != 100)
            <p class="text-xs text-orange-500 mt-1">Idealnya total bobot adalah 100</p>
        @endif
    </div>
</div>

<div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gradient-to-r from-white to-purple-50/30">
        <h3 class="font-bold text-gray-800">Daftar Kriteria Penilaian</h3>
        <a href="{{ route('admin.kriteria.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white text-sm font-medium shadow-md shadow-blue-500/20 transition-all">
            <span class="mr-2">➕</span> Tambah Kriteria
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                    <th class="px-6 py-4 font-medium">Kode</th>
                    <th class="px-6 py-4 font-medium">Nama Kriteria</th>
                    <th class="px-6 py-4 font-medium text-center">Jenis</th>
                    <th class="px-6 py-4 font-medium text-center">Bobot</th>
                    <th class="px-6 py-4 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($kriteria as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-bold text-blue-600">{{ $item->kode_kriteria }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $item->nama_kriteria }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            {{ $item->jenis === 'benefit' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($item->jenis) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center font-bold text-gray-600">{{ floatval($item->bobot) }}</td>
                    <td class="px-6 py-4 flex items-center justify-center gap-2">
                        <a href="{{ route('admin.kriteria.edit', $item->id) }}" class="px-3 py-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors text-xs font-medium">Edit</a>
                        <form action="{{ route('admin.kriteria.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus kriteria ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-colors text-xs font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada data kriteria SMART.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection