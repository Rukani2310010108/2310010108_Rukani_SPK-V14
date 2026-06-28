<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekomendasiRestok extends Model
{
    protected $table = 'rekomendasi_restoks';

    protected $fillable = [
        'kode_analisis',
        'tanggal_analisis',
        'user_id',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_analisis' => 'date',
        'user_id' => 'integer',
    ];

    /**
     * Relasi ke aktor yang menjalankan kalkulasi algoritma SMART.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke rincian nilai alternatif dan rekomendasi jumlah restok tiap obat.
     */
    public function detailRekomendasis(): HasMany
    {
        return $this->hasMany(DetailRekomendasi::class);
    }
}
