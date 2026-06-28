<?php

namespace App\Http\Controllers;

use App\Services\KadaluarsaService;
use Illuminate\Http\Request;

class KadaluarsaController extends Controller
{
    protected $kadaluarsaService;

    public function __construct(KadaluarsaService $kadaluarsaService)
    {
        $this->kadaluarsaService = $kadaluarsaService;
    }

    public function index(Request $request)
    {
        $result = $this->kadaluarsaService->getStatusAll();
        $dataKadaluarsa = $result->data;
        $summary = $result->summary;

        // Implementasi Search manual pada Collection
        $search = $request->input('search');
        if ($search) {
            $dataKadaluarsa = $dataKadaluarsa->filter(function ($item) use ($search) {
                return stripos($item->nama_obat, $search) !== false ||
                    stripos($item->kode_obat, $search) !== false ||
                    stripos($item->status, $search) !== false;
            });
        }

        // Pagination manual pada Collection
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1;
        $perPage = 10;
        $paginatedData = new \Illuminate\Pagination\LengthAwarePaginator(
            $dataKadaluarsa->forPage($currentPage, $perPage),
            $dataKadaluarsa->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );

        return view('kadaluarsa.index', [
            'dataKadaluarsa' => $paginatedData,
            'summary' => $summary,
            'search' => $search,
        ]);
    }
}
