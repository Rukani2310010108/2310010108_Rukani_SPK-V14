<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\User;
use App\Models\Penjualan;
use App\Services\KadaluarsaService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $kadaluarsaService;

    public function __construct(KadaluarsaService $kadaluarsaService)
    {
        $this->kadaluarsaService = $kadaluarsaService;
    }

    public function admin()
    {
        $totalObat = Obat::count();
        $totalUser = User::count();
        $stokMinimum = Obat::whereColumn('stok_saat_ini', '<=', 'stok_minimal')->get();

        $kadaluarsaSummary = $this->kadaluarsaService->getStatusAll()->summary;

        // Kita gunakan kembali nama variabel $kadaluarsa (tanpa tambahan Raw)
        $kadaluarsa = Obat::whereDate('tanggal_kadaluarsa', '<=', Carbon::now()->addDays(30))
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        return view('admin.dashboard', compact('totalObat', 'totalUser', 'stokMinimum', 'kadaluarsa', 'kadaluarsaSummary'));
    }

    public function apoteker()
    {
        $totalObat = Obat::count();
        $penjualanHariIni = Penjualan::whereDate('tanggal_penjualan', Carbon::today())->sum('total_harga');
        $jumlahTransaksi = Penjualan::whereDate('tanggal_penjualan', Carbon::today())->count();
        $monitoringStok = Obat::orderBy('stok_saat_ini', 'asc')->limit(10)->get();
        $kadaluarsaSummary = $this->kadaluarsaService->getStatusAll()->summary;

        return view('apoteker.dashboard', compact('totalObat', 'penjualanHariIni', 'jumlahTransaksi', 'monitoringStok', 'kadaluarsaSummary'));
    }
}
