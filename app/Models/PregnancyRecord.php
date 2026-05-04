<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PregnancyRecord extends Model
{
    protected $fillable = [
        'visit_id',
        'kunjungan_ke',
        'gpa',
        'hpht',
        'hpl',
        'usia_kehamilan',
        'tekanan_darah',
        'berat_badan',
        'lila',
        'tinggi_fundus',
        'djj',
        'keluhan_utama',
        'tindakan_saran',
    ];

    protected $casts = [
        'hpht' => 'date',
        'hpl' => 'date',
    ];

    /**
     * Relasi ke Visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get trimester kehamilan (computed)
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
     * Get trimester dalam format teks
     */
    public function getTrimesterTextAttribute(): string
    {
        return 'Trimester ' . $this->trimester;
    }

    /**
     * Cek status gizi berdasarkan LILA
     * KEK (Kurang Energi Kronis) jika LILA < 23.5 cm
     */
    public function getStatusGiziAttribute(): string
    {
        if (!$this->lila) {
            return 'Belum diukur';
        }

        if ($this->lila < 23.5) {
            return 'KEK (Kurang Energi Kronis)';
        } else {
            return 'Normal';
        }
    }

    /**
     * Cek apakah ibu hamil mengalami KEK
     */
    public function isKEK(): bool
    {
        return $this->lila && $this->lila < 23.5;
    }

    /**
     * Get perkiraan lahir (dari usia kehamilan sekarang)
     */
    public function getEstimasiLahirAttribute(): ?\Carbon\Carbon
    {
        if ($this->hpl) {
            return $this->hpl;
        }

        if ($this->hpht) {
            return $this->hpht->copy()->addDays(280);
        }

        if ($this->usia_kehamilan) {
            $sisaMinggu = 40 - $this->usia_kehamilan;
            return now()->addWeeks($sisaMinggu);
        }

        return null;
    }
}
