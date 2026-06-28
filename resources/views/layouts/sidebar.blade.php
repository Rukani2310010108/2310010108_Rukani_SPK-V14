<!-- Sidebar -->
<aside class="w-64 flex-shrink-0 border-r border-gray-100 flex flex-col h-full bg-white">
    <!-- Logo Brand -->
    <div class="h-20 flex items-center px-6 border-b border-gray-50">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-500/20 mr-3">
            TF
        </div>
        <div>
            <h1 class="text-lg font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-purple-700">
                TaskFlow
            </h1>
            <p class="text-[10px] text-gray-500 uppercase tracking-wider font-semibold">Inventory & SPK</p>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-1.5">
        <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu Utama</p>
        
        <!-- Link Dashboard Dinamis Berdasarkan Role -->
        @php
            $dashboardRoute = Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : route('apoteker.dashboard');
            $isDashboardActive = request()->routeIs('admin.dashboard') || request()->routeIs('apoteker.dashboard');
        @endphp
        
        <a href="{{ $dashboardRoute }}" class="flex items-center px-3 py-2.5 {{ $isDashboardActive ? 'bg-gradient-to-r from-blue-50 to-purple-50 text-blue-700' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
            <span class="mr-3">📊</span>
            Dashboard
        </a>

        <!-- RUANG LINGKUP MENU ADMIN -->
        @if(Auth::check() && Auth::user()->role === 'admin')
        <div class="pt-4 mb-2">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Master Data (Admin)</p>
            
            <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('admin.users.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">👥</span> Kelola User
            </a>
            
            <a href="{{ route('admin.obats.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('admin.obats.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">💊</span> Master Obat
            </a>
            
            <a href="{{ route('admin.kriteria.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('admin.kriteria.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">⚖️</span> Kriteria SMART
            </a>

            <a href="{{ route('admin.reports.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('admin.reports.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">📄</span> Cetak Laporan
            </a>
        </div>
        @endif

        <!-- RUANG LINGKUP MENU APOTEKER -->
        @if(Auth::check() && Auth::user()->role === 'apoteker')
        <div class="pt-4 mb-2">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Inventory & Kasir</p>
            
            <a href="{{ route('apoteker.penjualan.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('apoteker.penjualan.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">🛒</span> Transaksi Penjualan
            </a>
        </div>
        @endif

        <!-- MENU GLOBAL (Bisa diakses keduanya nanti) -->
        <!-- MENU GLOBAL (Bisa diakses keduanya nanti) -->
        <div class="pt-4 mb-2">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Analisis & Laporan</p>
            
            <a href="{{ route('minmax.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('minmax.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">📉</span> Monitoring Min-Max
            </a>

            <!-- Tambahkan Navigasi Kadaluarsa -->
            <a href="{{ route('kadaluarsa.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('kadaluarsa.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">⏳</span> Monitoring Kadaluarsa
            </a>
            
            <a href="{{ route('smart.index') }}" class="flex items-center px-3 py-2.5 {{ request()->routeIs('smart.*') ? 'text-blue-600 bg-blue-50/50' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }} font-medium rounded-xl transition-all">
                <span class="mr-3">📈</span> Analisis SPK SMART
            </a>
        </div>
    </nav>
</aside>