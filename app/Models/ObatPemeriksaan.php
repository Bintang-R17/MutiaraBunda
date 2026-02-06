<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObatPemeriksaan extends Model
{
    use HasFactory;

    protected $table = 'obat_pemeriksaan';
    
    // Nonaktifkan timestamps jika tabel tidak punya created_at & updated_at
    public $timestamps = false;

    protected $fillable = [
        'id_pemeriksaan',
        'id_obat',
        'jumlah',
        'subtotal',
    ];

    /**
     * Relasi ke tabel pemeriksaan (tambah_data)
     */
    public function pemeriksaan()
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    /**
     * Relasi ke tabel obat
     */
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat', 'id');
    }
}
