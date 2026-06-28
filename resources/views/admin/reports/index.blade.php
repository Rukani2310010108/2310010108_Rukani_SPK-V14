@extends('layouts.app')

@section('title', 'Pusat Laporan')
@section('header', 'Cetak Laporan (Export PDF)')

@section('content')
<div class="mb-6 p-6 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl shadow-lg shadow-blue-500/20 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
    <div class="relative z-10">
        <h2 class="text-2xl font-bold mb-1">TaskFlow Report Center</h2>
        <p class="text-blue-100 text-sm">Pilih jenis laporan yang ingin Anda unduh, tentukan rentang tanggal, lalu cetak dalam format PDF.</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- 1. Laporan Data Obat -->
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-2 flex items-center"><span class="mr-2">💊</span> Laporan Master Obat</h3>
        <p class="text-xs text-gray-500 mb-4">Mencetak daftar inventaris obat berdasarkan tanggal ditambahkan ke sistem.</p>
        
        <form action="{{ route('admin.reports.obat') }}" method="POST" target="_blank" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-01') }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-t') }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium rounded-xl shadow-md transition-colors">Download PDF</button>
        </form>
    </div>

    <!-- 2. Laporan Penjualan -->
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <h3 class="font-bold text-gray-800 mb-2 flex items-center"><span class="mr-2">🛒</span> Laporan Transaksi Penjualan</h3>
        <p class="text-xs text-gray-500 mb-4">Mencetak rekapitulasi nota penjualan kasir beserta total pendapatan.</p>
        
        <form action="{{ route('admin.reports.penjualan') }}" method="POST" target="_blank" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ date('Y-m-01') }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ date('Y-m-t') }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-gray-900 hover:bg-gray-800 text-white text-sm font-medium rounded-xl shadow-md transition-colors">Download PDF</button>
        </form>
    </div>

    <!-- 3. Laporan Min-Max -->
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
        <div>
            <h3 class="font-bold text-gray-800 mb-2 flex items-center"><span class="mr-2">📉</span> Laporan Analisis Min-Max</h3>
            <p class="text-xs text-gray-500 mb-4">Mencetak kondisi status stok obat secara *real-time* (Aman vs Restok) berdasarkan kalkulasi Average Usage.</p>
        </div>
        
        <form action="{{ route('admin.reports.minmax') }}" method="POST" target="_blank">
            @csrf
            <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 text-white text-sm font-medium rounded-xl shadow-md transition-colors">Generate PDF Realtime</button>
        </form>
    </div>

    <!-- 4. Laporan SPK SMART -->
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
        <div>
            <h3 class="font-bold text-gray-800 mb-2 flex items-center"><span class="mr-2">📈</span> Laporan Hasil SPK SMART</h3>
            <p class="text-xs text-gray-500 mb-4">Mencetak daftar rekomendasi prioritas restok obat berdasarkan pemeringkatan metode SMART.</p>
        </div>
        
        <form action="{{ route('admin.reports.smart') }}" method="POST" target="_blank">
            @csrf
            <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 text-white text-sm font-medium rounded-xl shadow-md transition-colors">Generate PDF Realtime</button>
        </form>
    </div>

</div>
@endsection