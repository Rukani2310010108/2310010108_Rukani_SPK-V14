<?php

namespace Database\Seeders;

use App\Models\KriteriaSmart;
use Illuminate\Database\Seeder;

class KriteriaSmartSeeder extends Seeder
{
    public function run(): void
    {
        $kriteria = [
            ['kode_kriteria' => 'C1', 'nama_kriteria' => 'Frekuensi Penjualan', 'bobot' => 30, 'jenis' => 'benefit'],
            ['kode_kriteria' => 'C2', 'nama_kriteria' => 'Sisa Stok', 'bobot' => 25, 'jenis' => 'cost'],
            ['kode_kriteria' => 'C3', 'nama_kriteria' => 'Harga', 'bobot' => 20, 'jenis' => 'cost'],
            ['kode_kriteria' => 'C4', 'nama_kriteria' => 'Lead Time', 'bobot' => 15, 'jenis' => 'cost'],
            ['kode_kriteria' => 'C5', 'nama_kriteria' => 'Umur Simpan', 'bobot' => 10, 'jenis' => 'benefit'],
        ];

        foreach ($kriteria as $item) {
            KriteriaSmart::create($item);
        }
    }
}
