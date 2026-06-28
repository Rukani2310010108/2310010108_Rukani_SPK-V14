<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Http\Requests\ObatStoreRequest;
use App\Http\Requests\ObatUpdateRequest;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $obats = Obat::when($search, function ($query, $search) {
            return $query->where('nama_obat', 'like', "%{$search}%")
                ->orWhere('kode_obat', 'like', "%{$search}%");
        })
            ->latest()
            ->paginate(10);

        return view('admin.obats.index', compact('obats', 'search'));
    }

    public function create()
    {
        return view('admin.obats.create');
    }

    public function store(ObatStoreRequest $request)
    {
        Obat::create($request->validated());
        return redirect()->route('admin.obats.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('admin.obats.edit', compact('obat'));
    }

    public function update(ObatUpdateRequest $request, Obat $obat)
    {
        $obat->update($request->validated());
        return redirect()->route('admin.obats.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('admin.obats.index')->with('success', 'Data obat berhasil dihapus.');
    }
}
