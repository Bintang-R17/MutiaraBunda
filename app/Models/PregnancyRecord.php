<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PregnancyRecord extends Model
{
    protected $fillable = [
        'visit_id',
        'usia_kehamilan',
        'tekanan_darah',
        'berat_badan',
        'tinggi_fundus',
        'keluhan_utama',
        'tindakan_saran',
    ];

    /**
     * Relasi ke Visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get trimester kehamilan
     */
    public function getTrimesterAttribute(): int
    {
        if ($this->usia_kehamilan <= 13) {
            return 1;
        } elseif ($this->usia_kehamilan <= 26) {
            return 2;
        } else {
            return 3;
        }
    }

    /**
     * Get perkiraan lahir (dari usia kehamilan sekarang)
     */
    public function getEstimasiLahirAttribute(): ?\Carbon\Carbon
    {
        $sisaMinggu = 40 - $this->usia_kehamilan;
        return now()->addWeeks($sisaMinggu);
    }
}
