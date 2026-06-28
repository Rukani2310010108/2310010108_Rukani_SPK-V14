<?php

namespace App\Services;

use App\Models\Obat;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MinMaxService
{
    /**
     * Kalkulasi parameter Min-Max untuk semua obat berdasarkan data historis
     * Default periode analisis: 30 Hari terakhir.
     */
    public function calculateAll(int $days = 30)
    {
        $obats = Obat::all();
        $startDate = Carbon::now()->subDays($days)->format('Y-m-d');

        // Mengambil semua data penjualan dalam 30 hari terakhir (Dikelompokkan per obat & tanggal)
        $penjualans = DB::table('detail_penjualans')
            ->join('penjualans', 'detail_penjualans.penjualan_id', '=', 'penjualans.id')
            ->where('penjualans.tanggal_penjualan', '>=', $startDate)
            ->select('obat_id', 'tanggal_penjualan', DB::raw('SUM(jumlah) as total_harian'))
            ->groupBy('obat_id', 'tanggal_penjualan')
            ->get();

        $groupedSales = $penjualans->groupBy('obat_id');
        $results = [];

        foreach ($obats as $obat) {
            $sales = $groupedSales->get($obat->id) ?? collect([]);

            $totalSales = $sales->sum('total_harian');
            $maxUsage = $sales->max('total_harian') ?? 0;

            $averageUsage = $totalSales / $days;
            $leadTime = $obat->lead_time; // Berasal dari database Obat

            // Kalkulasi Formula Min-Max
            $safetyStock = ($maxUsage * $leadTime) - ($averageUsage * $leadTime);
            $safetyStock = max(0, $safetyStock); // Menghindari nilai negatif jika data anomali

            $minimumStock = ($averageUsage * $leadTime) + $safetyStock;
            $maximumStock = 2 * ($averageUsage * $leadTime) + $safetyStock;

            // Penentuan Status
            $status = $obat->stok_saat_ini <= ceil($minimumStock) ? 'Restok' : 'Aman';

            $results[] = (object) [
                'id' => $obat->id,
                'kode_obat' => $obat->kode_obat,
                'nama_obat' => $obat->nama_obat,
                'kategori' => $obat->kategori,
                'stok_saat_ini' => $obat->stok_saat_ini,
                'lead_time' => $leadTime,
                'average_usage' => round($averageUsage, 2),
                'safety_stock' => ceil($safetyStock),
                'minimum_stock' => ceil($minimumStock),
                'maximum_stock' => ceil($maximumStock),
                'status' => $status,
                'is_kritis' => $obat->stok_saat_ini <= ceil($minimumStock)
            ];
        }

        return collect($results);
    }
}
