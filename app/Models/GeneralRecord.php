<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralRecord extends Model
{
    protected $fillable = [
        'visit_id',
        'keluhan',
        'pemeriksaan_singkat',
        'tindakan',
        'saran',
    ];

    /**
     * Relasi ke Visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
