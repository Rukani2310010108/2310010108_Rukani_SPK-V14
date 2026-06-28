<?php

namespace App\Services;

use App\Models\Obat;
use Carbon\Carbon;

class KadaluarsaService
{
    /**
     * Mengambil semua data obat dan mengkategorikan status kadaluarsanya.
     */
    public function getStatusAll()
    {
        $obats = Obat::all();
        $today = Carbon::today();

        $results = [];
        $summary = [
            'aman' => 0,
            'hampir_kadaluarsa' => 0,
            'kritis' => 0,
        ];

        foreach ($obats as $obat) {
            // Menghitung sisa hari (false = membiarkan nilai negatif jika sudah lewat masa exp)
            $sisaHari = (int) $today->diffInDays($obat->tanggal_kadaluarsa, false);

            if ($sisaHari <= 7) {
                $status = 'Kritis';
                $summary['kritis']++;
            } elseif ($sisaHari <= 30) {
                $status = 'Hampir Kadaluarsa';
                $summary['hampir_kadaluarsa']++;
            } else {
                $status = 'Aman';
                $summary['aman']++;
            }

            $results[] = (object) [
                'id' => $obat->id,
                'kode_obat' => $obat->kode_obat,
                'nama_obat' => $obat->nama_obat,
                'tanggal_kadaluarsa' => $obat->tanggal_kadaluarsa,
                'sisa_hari' => $sisaHari,
                'status' => $status,
                'stok' => $obat->stok_saat_ini,
            ];
        }

        // Mengurutkan dari yang paling mendesak (sisa hari paling kecil)
        $collection = collect($results)->sortBy('sisa_hari')->values();

        return (object) [
            'data' => $collection,
            'summary' => (object) $summary
        ];
    }
}
