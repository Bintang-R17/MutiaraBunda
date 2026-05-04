<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama
 * @property string|null $jenis_obat
 * @property float|int|string $harga
 */
class Obat extends Model
{
    use HasFactory;
    protected $table = 'obat';
    protected $fillable = [
        'nama',
        'jenis_obat',
        'harga',
    ];
    public $timestamps = false; 
}
