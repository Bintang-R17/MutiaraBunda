<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImmunizationVaccine extends Model
{
    use HasFactory;

    protected $fillable = [
        'immunization_registration_id',
        'jenis_vaksin',
        'dosis_ke',
        'harga',
        'lokasi_suntik',
        'catatan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'dosis_ke' => 'integer',
    ];

    /**
     * Relationship: Immunization Registration
     */
    public function registration()
    {
        return $this->belongsTo(ImmunizationRegistration::class, 'immunization_registration_id');
    }

    /**
     * Static: List Jenis Vaksin
     */
    public static function jenisVaksinList()
    {
        return [
            'BCG' => 'BCG (Bacillus Calmette-Guérin)',
            'Hepatitis B' => 'Hepatitis B',
            'Polio' => 'Polio',
            'DPT' => 'DPT (Difteri, Pertusis, Tetanus)',
            'Campak' => 'Campak',
            'MMR' => 'MMR (Measles, Mumps, Rubella)',
            'Hib' => 'Hib (Haemophilus influenzae type b)',
            'PCV' => 'PCV (Pneumokokus)',
            'Rotavirus' => 'Rotavirus',
            'Influenza' => 'Influenza',
            'Varicella' => 'Varicella (Cacar Air)',
            'Japanese Encephalitis' => 'Japanese Encephalitis',
        ];
    }

    /**
     * Check if completed (harga terisi)
     */
    public function isCompleted()
    {
        return !is_null($this->harga);
    }
}
