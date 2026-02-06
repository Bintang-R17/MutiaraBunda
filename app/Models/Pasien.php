<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'id';
    public $timestamps = false; // karena created_at ada tapi updated_at tidak

    protected $fillable = [
        'nama',
        'alamat',
        'no_telp',
        'tanggal_lahir',
        'jenis_kelamin',
        'created_at',
    ];

    /**
     * Relasi ke tabel tambah_data (history pemeriksaan)
     */
    public function pemeriksaan()
    {
        return $this->hasMany(Pemeriksaan::class, 'id_pasien', 'id')
                    ->orderBy('tanggal_periksa', 'desc');
    }

    /**
     * Relasi ke visits (sistem bidan)
     */
    public function visits()
    {
        return $this->hasMany(Visit::class, 'patient_id', 'id')
                    ->orderBy('waktu_datang', 'desc');
    }

    /**
     * Get umur pasien dalam tahun
     */
    public function getUmurAttribute(): int
    {
        return \Carbon\Carbon::parse($this->tanggal_lahir)->age;
    }
}
