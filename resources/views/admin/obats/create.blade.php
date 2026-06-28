@extends('layouts.app')

@section('title', 'Tambah Obat')
@section('header', 'Tambah Data Obat')

@section('content')
<div class="max-w-4xl bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 bg-gradient-to-r from-white to-blue-50/30">
        <h3 class="font-bold text-gray-800">Formulir Obat Baru</h3>
        <p class="text-sm text-gray-500">Lengkapi parameter inventaris dan perhitungan Min-Max.</p>
    </div>

    <form action="{{ route('admin.obats.store') }}" method="POST" class="p-6 space-y-6">
        @csrf
        
        <!-- Baris 1: Informasi Dasar -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kode Obat</label>
                <input type="text" name="kode_obat" value="{{ old('kode_obat') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                @error('kode_obat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Obat</label>
                <input type="text" name="nama_obat" value="{{ old('nama_obat') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
                @error('nama_obat') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Baris 2: Kategori & Tanggal -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kadaluarsa</label>
                <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- Baris 3: Parameter Min-Max & Lead Time -->
        <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100">
            <h4 class="text-sm font-semibold text-blue-800 mb-3">Parameter Min-Max Inventory</h4>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Stok Awal</label>
                    <input type="number" name="stok_saat_ini" value="{{ old('stok_saat_ini', 0) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Safety Stock (Min)</label>
                    <input type="number" name="stok_minimal" value="{{ old('stok_minimal', 0) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Stok Maksimal</label>
                    <input type="number" name="stok_maksimal" value="{{ old('stok_maksimal', 0) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Lead Time (Hari)</label>
                    <input type="number" name="lead_time" value="{{ old('lead_time', 0) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg">
                </div>
            </div>
        </div>

        <!-- Baris 4: Harga -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual') }}" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t border-gray-50">
            <a href="{{ route('admin.obats.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 rounded-xl shadow-md transition-all">Simpan Obat</button>
        </div>
    </form>
</div>
@endsection