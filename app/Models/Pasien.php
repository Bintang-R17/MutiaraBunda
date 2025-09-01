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
}
