<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Http\Requests\PenjualanStoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $penjualans = Penjualan::with(['detailPenjualans.obat', 'user'])
            ->when($search, function ($query, $search) {
                return $query->where('nomor_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('detailPenjualans.obat', function ($q) use ($search) {
                        $q->where('nama_obat', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10);

        return view('apoteker.penjualans.index', compact('penjualans', 'search'));
    }

    public function create()
    {
        // Hanya menampilkan obat yang memiliki stok lebih dari 0
        $obats = Obat::where('stok_saat_ini', '>', 0)->get();
        return view('apoteker.penjualans.create', compact('obats'));
    }

    public function store(PenjualanStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $obat = Obat::findOrFail($request->obat_id);

            // Validasi tambahan: Pastikan stok mencukupi
            if ($obat->stok_saat_ini < $request->jumlah) {
                return back()->withInput()->with('error', "Stok {$obat->nama_obat} tidak mencukupi. Sisa stok: {$obat->stok_saat_ini}");
            }

            $totalHarga = $obat->harga_jual * $request->jumlah;

            // Generate Nomor Transaksi (Contoh: TRX-20260627-XXXX)
            $nomorTransaksi = 'TRX-' . Carbon::parse($request->tanggal_penjualan)->format('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // 1. Buat Header Penjualan
            $penjualan = Penjualan::create([
                'nomor_transaksi' => $nomorTransaksi,
                'tanggal_penjualan' => $request->tanggal_penjualan,
                'total_harga' => $totalHarga,
                'user_id' => Auth::id(),
            ]);

            // 2. Buat Detail Penjualan
            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'obat_id' => $obat->id,
                'jumlah' => $request->jumlah,
                'harga_satuan' => $obat->harga_jual,
                'subtotal' => $totalHarga,
            ]);

            // 3. Kurangi Stok Obat
            $obat->decrement('stok_saat_ini', $request->jumlah);

            DB::commit();

            return redirect()->route('apoteker.penjualan.index')->with('success', 'Transaksi berhasil disimpan dan stok otomatis berkurang.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menyimpan transaksi: ' . $e->getMessage());
        }
    }

    public function destroy(Penjualan $penjualan)
    {
        // Fitur hapus dan pengembalian stok (Jika transaksi dibatalkan/void)
        try {
            DB::beginTransaction();

            // Kembalikan stok obat dari setiap detail item
            foreach ($penjualan->detailPenjualans as $detail) {
                $detail->obat->increment('stok_saat_ini', $detail->jumlah);
            }

            $penjualan->delete();

            DB::commit();
            return redirect()->route('apoteker.penjualan.index')->with('success', 'Transaksi dibatalkan dan stok obat telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membatalkan transaksi.');
        }
    }
}
