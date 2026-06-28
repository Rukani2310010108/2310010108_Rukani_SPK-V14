<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KriteriaSmart extends Model
{
    protected $table = 'kriteria_smarts';

    protected $fillable = [
        'kode_kriteria',
        'nama_kriteria',
        'bobot',
        'jenis',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    /**
     * Relasi ke parameter nilai / sub-kriteria di bawah kriteria ini.
     */
    public function subKriteriaSmarts(): HasMany
    {
        return $this->hasMany(SubKriteriaSmart::class);
    }
}
