@extends('layouts.auth')

@section('title', 'Daftar Apoteker - TaskFlow')
@section('brand_title', 'Pendaftaran Akun')
@section('brand_subtitle', 'Registrasi khusus untuk staff Apoteker baru')

@section('content')
<div class="bg-white border border-gray-100 rounded-3xl p-8 shadow-xl shadow-gray-100/50">
    <h3 class="text-xl font-semibold text-gray-800 mb-6">Buat Akun Baru</h3>

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        
        <!-- Name Input -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('name') border-red-500 @enderror"
                placeholder="Nama dan gelar (S.Farm)">
            @error('name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Input -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('email') border-red-500 @enderror"
                placeholder="nama@apotek.com">
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Input -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" id="password" name="password" required
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('password') border-red-500 @enderror"
                placeholder="Minimal 8 karakter">
            @error('password')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password Input -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                placeholder="Ulangi password">
        </div>

        <!-- Notice Role -->
        <div class="p-3 bg-gray-50 border border-gray-100 rounded-xl flex items-start gap-2.5">
            <span class="text-blue-600 mt-0.5">💡</span>
            <p class="text-xs text-gray-500 leading-relaxed">
                Pendaftaran mandiri otomatis terdaftar sebagai hak akses <strong class="text-gray-700">Apoteker</strong>.
            </p>
        </div>

        <!-- Submit Button -->
        <button type="submit" 
            class="w-full mt-2 py-3 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium shadow-md shadow-blue-500/10 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform active:scale-[0.98]">
            Daftar Akun Baru
        </button>
    </form>
</div>

<!-- Footer Link -->
<p class="text-center text-sm text-gray-500 mt-6">
    Sudah memiliki akun? 
    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-purple-600 transition-colors">Masuk di sini</a>
</p>
@endsection