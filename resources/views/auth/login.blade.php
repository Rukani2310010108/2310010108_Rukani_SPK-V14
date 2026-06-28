@extends('layouts.auth')

@section('title', 'Login - TaskFlow Inventory')
@section('brand_title', 'TaskFlow Inventory')
@section('brand_subtitle', 'Sistem Kontrol Min-Max & SPK SMART')

@section('content')
<div class="bg-white border border-gray-100 rounded-3xl p-8 shadow-xl shadow-gray-100/50">
    <h3 class="text-xl font-semibold text-gray-800 mb-6">Selamat Datang Kembali</h3>

    <!-- Alert Flash Message -->
    @if(session('error'))
        <div class="mb-4 p-4 text-sm text-red-700 bg-red-50 border border-red-100 rounded-xl">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 p-4 text-sm text-green-700 bg-green-50 border border-green-100 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-5">
        @csrf
        
        <!-- Email Input -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('email') border-red-500 @enderror"
                placeholder="nama@apotek.com">
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Input -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
            <input type="password" id="password" name="password" required
                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                placeholder="••••••••">
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center text-gray-600 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <span class="ml-2 select-none">Ingat saya</span>
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" 
            class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium shadow-md shadow-blue-500/10 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform active:scale-[0.98]">
            Masuk ke Sistem
        </button>
    </form>
</div>

<!-- Footer Link -->
<p class="text-center text-sm text-gray-500 mt-6">
    Belum punya akun apoteker? 
    <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-purple-600 transition-colors">Daftar Sekarang</a>
</p>
@endsection