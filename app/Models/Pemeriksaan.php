<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id_pemeriksaan
 * @property int|null $visit_id
 * @property int $id_pasien
 * @property string|null $jenis_kunjungan
 * @property \Illuminate\Support\Carbon|string|null $tanggal_periksa
 * @property string|null $tensi
 * @property float|int|string|null $suhu
 * @property int|null $umur
 * @property float|int|string|null $tinggi_badan
 * @property float|int|string|null $berat_badan
 * @property string|null $nama_pemeriksa
 * @property string|null $diagnosa
 * @property string|null $tindakan
 * @property float|int|string|null $total_harga
 * @property string|null $status
 * @property-read \App\Models\Pasien|null $pasien
 * @property-read \App\Models\Visit|null $visit
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ObatPemeriksaan> $obatPemeriksaan
 */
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
        'visit_id',
        'id_pasien',
        'jenis_kunjungan',
        'tanggal_periksa',
        'tensi',
        'suhu',
        'umur',
        'tinggi_badan',
        'berat_badan',
        'nama_pemeriksa',
        'diagnosa',
        'tindakan',
        'catatan_medis',
        'total_harga',
        'status',
    ];

    /**
     * Gunakan id_pemeriksaan sebagai route key agar link tetap konsisten.
     */
    public function getRouteKeyName(): string
    {
        return 'id_pemeriksaan';
    }

    /**
     * Relasi ke tabel pasien
     */
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id');
    }

    /**
     * Relasi ke tabel visits (Master Kunjungan)
     * Satu pemeriksaan medis belong to satu kunjungan
     */
    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id');
    }

    /**
     * Relasi ke tabel obat_pemeriksaan
     */
    public function obatPemeriksaan()
    {
        return $this->hasMany(ObatPemeriksaan::class, 'tambah_data_id');
    }
}
