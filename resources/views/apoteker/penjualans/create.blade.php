@extends('layouts.app')

@section('title', 'Input Penjualan')
@section('header', 'Input Transaksi Penjualan')

@section('content')
<div class="max-w-2xl bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-50 bg-gradient-to-r from-white to-blue-50/30">
        <h3 class="font-bold text-gray-800">Form Transaksi Kasir</h3>
        <p class="text-sm text-gray-500">Stok obat akan berkurang secara otomatis setelah transaksi disimpan.</p>
    </div>

    <form action="{{ route('apoteker.penjualan.store') }}" method="POST" class="p-6 space-y-6">
        @csrf
        
        <div class="space-y-5">
            <!-- Tanggal Transaksi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi</label>
                <!-- Set default valuenya adalah hari ini -->
                <input type="date" name="tanggal_penjualan" value="{{ old('tanggal_penjualan', date('Y-m-d')) }}" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('tanggal_penjualan') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
            
            <!-- Pilih Obat -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Obat</label>
                <select name="obat_id" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    <option value="" disabled selected>-- Pilih Obat Tersedia --</option>
                    @foreach($obats as $obat)
                        <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }}>
                            {{ $obat->kode_obat }} - {{ $obat->nama_obat }} (Stok: {{ $obat->stok_saat_ini }} | Rp {{ number_format($obat->harga_jual, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('obat_id') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>

            <!-- Jumlah -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Pembelian</label>
                <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('jumlah') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t border-gray-50">
            <a href="{{ route('apoteker.penjualan.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 rounded-xl shadow-md transition-all">
                Proses Transaksi
            </button>
        </div>
    </form>
</div>
@endsection