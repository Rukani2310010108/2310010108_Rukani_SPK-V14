<?php

namespace App\Http\Controllers;

use App\Services\SmartService;
use Illuminate\Http\Request;

class SmartController extends Controller
{
    protected $smartService;

    public function __construct(SmartService $smartService)
    {
        $this->smartService = $smartService;
    }

    public function index()
    {
        // 1. Controller HANYA memanggil service
        $smartData = $this->smartService->calculate();

        $kriteria = $smartData->kriteria ?? [];
        $alternatives = $smartData->alternatives ?? collect([]);

        // Implementasi Pagination manual untuk Collection (Ranking 1-10 per halaman)
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 10;
        $paginatedData = new \Illuminate\Pagination\LengthAwarePaginator(
            $alternatives->forPage($currentPage, $perPage),
            $alternatives->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        return view('smart.index', compact('kriteria', 'paginatedData'));
    }
}
