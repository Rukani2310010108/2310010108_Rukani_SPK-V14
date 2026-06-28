<?php

namespace App\Http\Controllers;

use App\Services\MinMaxService;
use Illuminate\Http\Request;

class MinMaxController extends Controller
{
    protected $minMaxService;

    // Injeksi Service ke dalam Controller
    public function __construct(MinMaxService $minMaxService)
    {
        $this->minMaxService = $minMaxService;
    }

    public function index(Request $request)
    {
        // Panggil service untuk menghitung semua data obat
        $dataMinMax = $this->minMaxService->calculateAll();

        // Implementasi Search manual pada Collection
        $search = $request->input('search');
        if ($search) {
            $dataMinMax = $dataMinMax->filter(function ($item) use ($search) {
                return stripos($item->nama_obat, $search) !== false ||
                    stripos($item->kode_obat, $search) !== false;
            });
        }

        // Hitung statistik untuk notifikasi alert
        $totalKritis = $dataMinMax->where('is_kritis', true)->count();

        // Implementasi Pagination manual pada Collection (Karena data bukan dari Eloquent builder)
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 10;
        $paginatedData = new \Illuminate\Pagination\LengthAwarePaginator(
            $dataMinMax->forPage($currentPage, $perPage),
            $dataMinMax->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        return view('minmax.index', [
            'dataMinMax' => $paginatedData,
            'search' => $search,
            'totalKritis' => $totalKritis
        ]);
    }
}
