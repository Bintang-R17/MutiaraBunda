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

    // field yang boleh diisi
    protected $fillable = [
        'id_pemeriksaan',
        'id_pasien',
        'tanggal_periksa',
        'tensi',
        'umur',
        'tinggi_badan',
        'berat_badan',
        'nama_pemeriksa',
        'diagnosa',
        'tindakan',
        'total_harga',
        'status',
    ];
}
