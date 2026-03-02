<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KbRecord extends Model
{
    protected $fillable = [
        'visit_id',
        'metode_kb',
        'jenis_detail',
        'jumlah_anak_laki',
        'jumlah_anak_perempuan',
        'catatan',
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }
}
