<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Services\MinMaxService;
use App\Services\SmartService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected $minMaxService;
    protected $smartService;

    public function __construct(MinMaxService $minMaxService, SmartService $smartService)
    {
        $this->minMaxService = $minMaxService;
        $this->smartService = $smartService;
    }

    // Menampilkan halaman Pusat Laporan
    public function index()
    {
        return view('admin.reports.index');
    }

    // Cetak Laporan Data Obat
    public function cetakObat(Request $request)
    {
        $startDate = $request->start_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?: Carbon::now()->endOfMonth()->format('Y-m-d');

        $obats = Obat::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->get();

        $pdf = Pdf::loadView('reports.pdf.obat', compact('obats', 'startDate', 'endDate'));
        return $pdf->download('laporan-data-obat-' . time() . '.pdf');
    }

    // Cetak Laporan Penjualan
    public function cetakPenjualan(Request $request)
    {
        $startDate = $request->start_date ?: Carbon::now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?: Carbon::now()->endOfMonth()->format('Y-m-d');

        $penjualans = Penjualan::with('detailPenjualans.obat', 'user')
            ->whereBetween('tanggal_penjualan', [$startDate, $endDate])
            ->orderBy('tanggal_penjualan', 'asc')
            ->get();

        $pdf = Pdf::loadView('reports.pdf.penjualan', compact('penjualans', 'startDate', 'endDate'));
        return $pdf->download('laporan-penjualan-' . time() . '.pdf');
    }

    // Cetak Laporan Min-Max
    public function cetakMinMax()
    {
        // Parameter tanggal bisa diabaikan karena Min-Max memantau stok realtime saat ini
        $dataMinMax = $this->minMaxService->calculateAll();
        $tanggalCetak = Carbon::now()->format('d F Y');

        $pdf = Pdf::loadView('reports.pdf.minmax', compact('dataMinMax', 'tanggalCetak'));
        // Set orientasi kertas menjadi landscape karena kolomnya banyak
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('laporan-minmax-' . time() . '.pdf');
    }

    // Cetak Laporan SMART
    public function cetakSmart()
    {
        // Parameter tanggal diabaikan karena SMART memantau status prioritas restok saat ini
        $smartData = $this->smartService->calculate();
        $alternatives = $smartData->alternatives ?? collect([]);
        $tanggalCetak = Carbon::now()->format('d F Y');

        $pdf = Pdf::loadView('reports.pdf.smart', compact('alternatives', 'tanggalCetak'));
        return $pdf->download('laporan-spk-smart-' . time() . '.pdf');
    }
}
