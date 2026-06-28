<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $table = 'obats';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'kategori',
        'stok_saat_ini',
        'stok_minimal',
        'stok_maksimal',
        'lead_time', // Field baru
        'harga_beli',
        'harga_jual',
        'tanggal_kadaluarsa',
    ];

    protected $casts = [
        'stok_saat_ini' => 'integer',
        'stok_minimal' => 'integer',
        'stok_maksimal' => 'integer',
        'lead_time' => 'integer',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'tanggal_kadaluarsa' => 'date',
    ];

    public function detailPenjualans(): HasMany
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    public function detailRekomendasis(): HasMany
    {
        return $this->hasMany(DetailRekomendasi::class);
    }
}
