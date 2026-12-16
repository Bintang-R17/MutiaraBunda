<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImmunizationRecord extends Model
{
    protected $fillable = [
        'visit_id',
        'jenis_imunisasi',
        'dosis_ke',
        'lokasi_suntik',
        'catatan_reaksi',
    ];

    protected $casts = [
        'dosis_ke' => 'integer',
    ];

    /**
     * Relasi ke Visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
