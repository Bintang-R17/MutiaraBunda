<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    use HasFactory;

    // kasih tau Laravel kalau nama tabelnya bukan "pemeriksaans"
    protected $table = 'tambah_data';

    // jika primary key bukan 'id', set di sini
    protected $primaryKey = 'id_pemeriksaan';

    // kalau primary key bukan auto increment / bukan integer
    public $incrementing = false;
    protected $keyType = 'string';

    //Nonaktifkan timestamps (created_at & updated_at)
    public $timestamps = false;

    // field yang boleh diisi
    protected $fillable = [
        'id_pemeriksaan',
        'id_pasien',
        'tanggal_periksa',
        'tensi',
        'suhu',
        'umur',
        'tinggi_badan',
        'berat_badan',
        'nama_pemeriksa',
        'diagnosa',
        'tindakan',
        'total_harga',
        'status',
    ];

    /**
     * Relasi ke tabel pasien
     */
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id');
    }

    /**
     * Relasi ke tabel obat_pemeriksaan
     */
    public function obatPemeriksaan()
    {
        return $this->hasMany(ObatPemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    /**
     * Relasi ke Visit (sistem bidan)
     * Visit dibuat bersamaan dengan pemeriksaan, relasi berdasarkan patient_id & waktu
     */
    public function visit()
    {
        return $this->hasOne(Visit::class, 'patient_id', 'id_pasien')
                    ->whereDate('waktu_datang', $this->tanggal_periksa)
                    ->latest('waktu_datang');
    }
}
