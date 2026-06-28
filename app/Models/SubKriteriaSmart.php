<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubKriteriaSmart extends Model
{
    protected $table = 'sub_kriteria_smarts';

    protected $fillable = [
        'kriteria_smart_id',
        'nama_sub_kriteria',
        'nilai_bobot_sub',
        'keterangan_parameter',
    ];

    protected $casts = [
        'kriteria_smart_id' => 'integer',
        'nilai_bobot_sub' => 'integer',
    ];

    /**
     * Relasi balik ke kriteria induknya.
     */
    public function kriteriaSmart(): BelongsTo
    {
        return $this->belongsTo(KriteriaSmart::class, 'kriteria_smart_id');
    }
}
