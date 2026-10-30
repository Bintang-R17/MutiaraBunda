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
        'harga',
    ];

    protected $casts = [
        'dosis_ke' => 'integer',
        'harga' => 'decimal:2',
    ];

    /**
     * Relasi ke Visit
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Jadwal imunisasi standar
     */
    public static function jadwalImunisasi(): array
    {
        return [
            'BCG' => ['dosis' => 1, 'usia_bulan' => [0]],
            'Hepatitis B' => ['dosis' => 4, 'usia_bulan' => [0, 1, 2, 18]],
            'Polio' => ['dosis' => 4, 'usia_bulan' => [1, 2, 3, 4]],
            'DPT' => ['dosis' => 3, 'usia_bulan' => [2, 4, 6]],
            'Campak' => ['dosis' => 2, 'usia_bulan' => [9, 24]],
            'MMR' => ['dosis' => 1, 'usia_bulan' => [15]],
        ];
    }

    /**
     * Get jadwal dosis berikutnya
     */
    public function getJadwalBerikutnya(): ?int
    {
        $jadwal = self::jadwalImunisasi();
        
        if (!isset($jadwal[$this->jenis_imunisasi])) {
            return null;
        }

        $dosisArray = $jadwal[$this->jenis_imunisasi]['usia_bulan'];
        $indexBerikutnya = $this->dosis_ke; // next dose index

        return $dosisArray[$indexBerikutnya] ?? null;
    }
}
