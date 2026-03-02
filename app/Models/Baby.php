<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Baby extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bayi',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_ibu',
        'nama_ayah',
        'alamat',
        'dukuh',
        'rt',
        'rw',
        'no_telp',
        'berat_lahir',
        'tinggi_lahir',
        'golongan_darah',
        'catatan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'datetime',
        'berat_lahir' => 'decimal:2',
        'tinggi_lahir' => 'decimal:2',
        'nik' => 'encrypted',
    ];

    /**
     * Relationship: Immunization Registrations
     */
    public function immunizationRegistrations()
    {
        return $this->hasMany(ImmunizationRegistration::class, 'baby_id');
    }

    /**
     * Accessor: Usia dalam bulan
     */
    public function getUsiaBulanAttribute()
    {
        return $this->tanggal_lahir->diffInMonths(Carbon::now());
    }

    /**
     * Accessor: Usia dalam tahun
     */
    public function getUsiaTahunAttribute()
    {
        return $this->tanggal_lahir->diffInYears(Carbon::now());
    }

    /**
     * Accessor: Usia format lengkap (X tahun Y bulan)
     */
    public function getUsiaLengkapAttribute()
    {
        $years = $this->tanggal_lahir->diffInYears(Carbon::now());
        $months = $this->tanggal_lahir->copy()->addYears($years)->diffInMonths(Carbon::now());
        
        if ($years > 0) {
            return $years . ' tahun ' . $months . ' bulan';
        } else {
            return $months . ' bulan';
        }
    }

    /**
     * Accessor: Jenis kelamin lengkap
     */
    public function getJenisKelaminLengkapAttribute()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Scope: Search by name
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('nama_bayi', 'like', "%{$term}%")
                    ->orWhere('nama_ibu', 'like', "%{$term}%")
                    ->orWhere('nama_ayah', 'like', "%{$term}%");
    }

    /**
     * Check if baby is eligible for immunization (< 5 years)
     */
    public function isEligibleForImmunization()
    {
        return $this->usia_tahun < 5;
    }
}
