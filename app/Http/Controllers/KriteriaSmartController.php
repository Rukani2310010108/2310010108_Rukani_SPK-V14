<?php

namespace App\Http\Controllers;

use App\Models\KriteriaSmart;
use App\Http\Requests\KriteriaStoreRequest;
use App\Http\Requests\KriteriaUpdateRequest;
use Illuminate\Http\Request;

class KriteriaSmartController extends Controller
{
    public function index()
    {
        // Menampilkan semua kriteria, diurutkan berdasarkan kode
        $kriteria = KriteriaSmart::orderBy('kode_kriteria', 'asc')->get();
        $totalBobot = $kriteria->sum('bobot');

        return view('admin.kriteria.index', compact('kriteria', 'totalBobot'));
    }

    public function create()
    {
        return view('admin.kriteria.create');
    }

    public function store(KriteriaStoreRequest $request)
    {
        KriteriaSmart::create($request->validated());
        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria SMART berhasil ditambahkan.');
    }

    public function edit(KriteriaSmart $kriterium) // Parameter disesuaikan dengan ejaan Laravel
    {
        return view('admin.kriteria.edit', ['kriteria' => $kriterium]);
    }

    public function update(KriteriaUpdateRequest $request, KriteriaSmart $kriterium)
    {
        $kriterium->update($request->validated());
        return redirect()->route('admin.kriteria.index')->with('success', 'Data Kriteria berhasil diperbarui.');
    }

    public function destroy(KriteriaSmart $kriterium)
    {
        $kriterium->delete();
        return redirect()->route('admin.kriteria.index')->with('success', 'Kriteria berhasil dihapus.');
    }
}
