<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow Inventory') - Sistem Inventory Obat</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom Scrollbar untuk mempercantik tampilan */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="flex h-screen bg-white text-gray-800 font-sans antialiased overflow-hidden">

    <!-- Memanggil Komponen Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col h-full relative">
        
        <!-- Header / Navbar -->
        <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-8 flex-shrink-0 sticky top-0 z-10">
            <!-- Page Title -->
            <h2 class="text-xl font-bold text-gray-800">
                @yield('header', 'Dashboard')
            </h2>

            <!-- User Profile & Logout -->
            <div class="flex items-center gap-6">
                <!-- User Info -->
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name ?? 'User' }}</p>
                    <p class="text-xs text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 font-medium capitalize">
                        {{ Auth::user()->role ?? 'Role' }}
                    </p>
                </div>
                
                <!-- Separator -->
                <div class="h-8 w-px bg-gray-200"></div>

                <!-- Logout Form -->
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="flex items-center text-sm font-medium text-red-500 hover:text-red-700 hover:bg-red-50 px-3 py-2 rounded-lg transition-all">
                        <span class="mr-2">🚪</span> Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Area (Dynamic Content) -->
        <main class="flex-1 overflow-y-auto p-8 bg-white">
            
            <!-- Menampilkan Flash Message Global (Jika ada) -->
            @if(session('success'))
                <div class="mb-6 p-4 text-sm text-green-700 bg-green-50 border border-green-100 rounded-xl flex items-center">
                    <span class="mr-2">✅</span> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 text-sm text-red-700 bg-red-50 border border-red-100 rounded-xl flex items-center">
                    <span class="mr-2">⚠️</span> {{ session('error') }}
                </div>
            @endif

            <!-- Tempat Komponen Halaman Disisipkan -->
            @yield('content')

        </main>
    </div>

</body>
</html>