<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildRecord extends Model
{
    protected $fillable = [
        'visit_id',
        'berat_badan',
        'tinggi_badan',
        'suhu_tubuh',
        'keluhan',
        'tindakan_edukasi',
    ];

    /**
     * Relasi ke Visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get umur anak dalam bulan (dari patient tanggal_lahir)
     */
    public function getUmurBulanAttribute(): int
    {
        $tanggalLahir = $this->visit->patient->tanggal_lahir;
        return \Carbon\Carbon::parse($tanggalLahir)->diffInMonths(now());
    }

    /**
     * Get umur anak dalam tahun
     */
    public function getUmurTahunAttribute(): float
    {
        $tanggalLahir = $this->visit->patient->tanggal_lahir;
        return round(\Carbon\Carbon::parse($tanggalLahir)->diffInYears(now(), true), 1);
    }

    /**
     * Check apakah suhu demam
     */
    public function isDemam(): bool
    {
        return $this->suhu_tubuh && $this->suhu_tubuh >= 37.5;
    }
}
