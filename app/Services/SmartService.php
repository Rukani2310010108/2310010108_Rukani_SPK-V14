<?php

namespace App\Services;

use App\Models\Obat;
use App\Models\KriteriaSmart;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SmartService
{
    /**
     * Mengeksekusi seluruh tahapan metode SMART.
     */
    public function calculate()
    {
        // 1. Ambil Kriteria dan Lakukan Normalisasi Bobot
        $kriterias = KriteriaSmart::all();
        if ($kriterias->isEmpty()) {
            return collect([]);
        }

        $totalBobot = $kriterias->sum('bobot');
        $kriteriaNormalisasi = [];

        foreach ($kriterias as $k) {
            $kriteriaNormalisasi[$k->kode_kriteria] = (object) [
                'nama' => $k->nama_kriteria,
                'jenis' => $k->jenis,
                'bobot_asli' => $k->bobot,
                'bobot_normalisasi' => $k->bobot / $totalBobot
            ];
        }

        // 2. Ambil Alternatif (Data Obat) dan Tentukan Nilai Parameter (Raw Data)
        $obats = Obat::all();
        $startDate = Carbon::now()->subDays(30)->format('Y-m-d');

        // Mengambil data frekuensi penjualan 30 hari terakhir
        $penjualans = DB::table('detail_penjualans')
            ->join('penjualans', 'detail_penjualans.penjualan_id', '=', 'penjualans.id')
            ->where('penjualans.tanggal_penjualan', '>=', $startDate)
            ->select('obat_id', DB::raw('SUM(jumlah) as total_terjual'))
            ->groupBy('obat_id')
            ->pluck('total_terjual', 'obat_id');

        $alternatives = [];
        $minMaxValues = [];

        // Inisialisasi array untuk mencari nilai Min dan Max tiap kriteria
        foreach (['C1', 'C2', 'C3', 'C4', 'C5'] as $kode) {
            $minMaxValues[$kode] = ['min' => null, 'max' => null];
        }

        foreach ($obats as $obat) {
            // Mapping nilai raw ke kriteria (asumsi kode kriteria C1-C5 sesuai seeder)
            $rawValues = [
                'C1' => $penjualans->get($obat->id) ?? 0, // Frekuensi Penjualan
                'C2' => $obat->stok_saat_ini,             // Sisa Stok
                'C3' => $obat->harga_beli,                // Harga
                'C4' => $obat->lead_time,                 // Lead Time
                'C5' => Carbon::now()->diffInDays($obat->tanggal_kadaluarsa, false) > 0
                    ? Carbon::now()->diffInDays($obat->tanggal_kadaluarsa, false)
                    : 0, // Umur Simpan (Hari)
            ];

            // Simpan nilai raw untuk dicari min/max-nya nanti
            foreach ($rawValues as $kode => $val) {
                if ($minMaxValues[$kode]['min'] === null || $val < $minMaxValues[$kode]['min']) $minMaxValues[$kode]['min'] = $val;
                if ($minMaxValues[$kode]['max'] === null || $val > $minMaxValues[$kode]['max']) $minMaxValues[$kode]['max'] = $val;
            }

            $alternatives[] = (object) [
                'obat' => $obat,
                'raw_values' => $rawValues,
                'utilities' => [],
                'nilai_akhir' => 0
            ];
        }

        // 3. Hitung Utility (Ui) dan Nilai Akhir (Vi)
        foreach ($alternatives as $alt) {
            $nilaiAkhir = 0;

            foreach ($alt->raw_values as $kode => $val) {
                // Pastikan kriteria tersebut ada di database (jika ada yang terhapus)
                if (!isset($kriteriaNormalisasi[$kode])) continue;

                $kriteria = $kriteriaNormalisasi[$kode];
                $cMin = $minMaxValues[$kode]['min'];
                $cMax = $minMaxValues[$kode]['max'];

                $utility = 0;

                // Mencegah Division by Zero jika semua nilai alternatif sama
                if ($cMax != $cMin) {
                    if ($kriteria->jenis === 'benefit') {
                        $utility = ($val - $cMin) / ($cMax - $cMin);
                    } else { // Cost
                        $utility = ($cMax - $val) / ($cMax - $cMin);
                    }
                }

                $alt->utilities[$kode] = $utility;

                // V_i = U_i * W_j
                $nilaiAkhir += ($utility * $kriteria->bobot_normalisasi);
            }

            $alt->nilai_akhir = $nilaiAkhir;
        }

        // 4. Ranking (Urutkan berdasarkan nilai akhir tertinggi)
        $rankedAlternatives = collect($alternatives)->sortByDesc('nilai_akhir')->values();

        // Tambahkan atribut rank
        $rankedAlternatives->each(function ($item, $key) {
            $item->rank = $key + 1;
        });

        return (object) [
            'kriteria' => $kriteriaNormalisasi,
            'alternatives' => $rankedAlternatives
        ];
    }
}
