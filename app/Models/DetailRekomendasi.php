<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailRekomendasi extends Model
{
    protected $table = 'detail_rekomendasis';

    protected $fillable = [
        'rekomendasi_restok_id',
        'obat_id',
        'nilai_akhir_smart',
        'ranking',
        'status_rekomendasi',
        'saran_jumlah_restok',
    ];

    protected $casts = [
        'rekomendasi_restok_id' => 'integer',
        'obat_id' => 'integer',
        'nilai_akhir_smart' => 'decimal:4',
        'ranking' => 'integer',
        'saran_jumlah_restok' => 'integer',
    ];

    /**
     * Relasi balik ke sesi/induk analisis rekomendasi restok.
     */
    public function rekomendasiRestok(): BelongsTo
    {
        return $this->belongsTo(RekomendasiRestok::class, 'rekomendasi_restok_id');
    }

    /**
     * Relasi ke data obat yang dianalisis.
     */
    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }
}
