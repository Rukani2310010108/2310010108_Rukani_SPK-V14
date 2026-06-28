@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Overview Admin')

@section('content')

    <!-- Alert Notifikasi Kadaluarsa -->
    @if(isset($kadaluarsaSummary) && ($kadaluarsaSummary->kritis > 0 || $kadaluarsaSummary->hampir_kadaluarsa > 0))
    <div class="mb-6 bg-white border {{ $kadaluarsaSummary->kritis > 0 ? 'border-red-200' : 'border-orange-200' }} rounded-2xl shadow-sm overflow-hidden flex flex-col sm:flex-row items-center justify-between">
        <div class="flex items-center p-5">
            <div class="w-12 h-12 rounded-full {{ $kadaluarsaSummary->kritis > 0 ? 'bg-red-50 text-red-500' : 'bg-orange-50 text-orange-500' }} flex items-center justify-center text-xl mr-4">
                {{ $kadaluarsaSummary->kritis > 0 ? '🚨' : '⚠️' }}
            </div>
            <div>
                <h3 class="font-bold {{ $kadaluarsaSummary->kritis > 0 ? 'text-red-800' : 'text-orange-800' }} text-lg">Peringatan Masa Kadaluarsa Obat!</h3>
                <p class="text-sm text-gray-600 mt-0.5">
                    Terdapat 
                    @if($kadaluarsaSummary->kritis > 0)
                        <strong class="text-red-600">{{ $kadaluarsaSummary->kritis }} obat berstatus KRITIS (≤ 7 Hari)</strong>
                    @endif
                    @if($kadaluarsaSummary->kritis > 0 && $kadaluarsaSummary->hampir_kadaluarsa > 0) dan @endif
                    @if($kadaluarsaSummary->hampir_kadaluarsa > 0)
                        <strong class="text-orange-600">{{ $kadaluarsaSummary->hampir_kadaluarsa }} obat Hampir Kadaluarsa (≤ 30 Hari)</strong>.
                    @endif
                </p>
            </div>
        </div>
        <div class="p-5 sm:pl-0 w-full sm:w-auto">
            <a href="{{ route('kadaluarsa.index') }}" class="block text-center px-5 py-2.5 {{ $kadaluarsaSummary->kritis > 0 ? 'bg-red-600 hover:bg-red-700' : 'bg-orange-500 hover:bg-orange-600' }} text-white text-sm font-medium rounded-xl shadow-md transition-colors w-full whitespace-nowrap">
                Cek Detail Expired
            </a>
        </div>
    </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Obat -->
        <div class="bg-white p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-blue-50 to-purple-50 rounded-bl-full -mr-4 -mt-4"></div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Total Data Obat</h3>
            <p class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                {{ number_format($totalObat) }}
            </p>
        </div>
        
        <!-- Total User -->
        <div class="bg-white p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-gradient-to-br from-blue-50 to-purple-50 rounded-bl-full -mr-4 -mt-4"></div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Total Pengguna</h3>
            <p class="text-3xl font-bold text-gray-800">
                {{ number_format($totalUser) }}
            </p>
        </div>

        <!-- Notif Stok Minimum -->
        <div class="bg-white p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-red-50 rounded-bl-full -mr-4 -mt-4"></div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Peringatan Stok Min</h3>
            <p class="text-3xl font-bold text-red-500">
                {{ number_format($stokMinimum->count()) }}
            </p>
        </div>

        <!-- Notif Kadaluarsa -->
        <div class="bg-white p-6 border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-shadow relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-orange-50 rounded-bl-full -mr-4 -mt-4"></div>
            <h3 class="text-gray-500 text-sm font-medium mb-1">Peringatan Kadaluarsa</h3>
            <p class="text-3xl font-bold text-orange-500">
                {{ number_format($kadaluarsa->count()) }}
            </p>
        </div>
    </div>

    <!-- Data Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Tabel Notifikasi Stok Minimum -->
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gradient-to-r from-white to-blue-50/30">
                <h3 class="font-bold text-gray-800">Obat Menipis (Di Bawah Min)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 font-medium">Nama Obat</th>
                            <th class="px-6 py-3 font-medium">Stok Saat Ini</th>
                            <th class="px-6 py-3 font-medium">Batas Min</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($stokMinimum as $obat)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $obat->nama_obat }}</td>
                            <td class="px-6 py-3">
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded-lg text-xs font-bold">{{ $obat->stok_saat_ini }}</span>
                            </td>
                            <td class="px-6 py-3 text-gray-500">{{ $obat->stok_minimal }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-400">Semua stok obat dalam kondisi aman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Notifikasi Kadaluarsa -->
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gradient-to-r from-white to-purple-50/30">
                <h3 class="font-bold text-gray-800">Peringatan Kadaluarsa (< 30 Hari)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 font-medium">Nama Obat</th>
                            <th class="px-6 py-3 font-medium">Tanggal Expired</th>
                            <th class="px-6 py-3 font-medium">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($kadaluarsa as $obat)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $obat->nama_obat }}</td>
                            <td class="px-6 py-3">
                                <span class="text-orange-600 font-semibold">{{ \Carbon\Carbon::parse($obat->tanggal_kadaluarsa)->format('d M Y') }}</span>
                            </td>
                            <td class="px-6 py-3 text-gray-500">{{ $obat->stok_saat_ini }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-400">Tidak ada obat yang mendekati masa kadaluarsa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
@endsection