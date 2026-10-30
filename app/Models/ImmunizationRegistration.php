<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ImmunizationRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'baby_id',
        'tanggal_registrasi',
        'nomor_antrian',
        'status',
        'petugas_registrasi',
        'petugas_vaksinasi',
        'waktu_selesai',
        'migrated_at',
    ];

    protected $casts = [
        'tanggal_registrasi' => 'date',
        'waktu_selesai' => 'datetime',
        'migrated_at' => 'datetime',
    ];

    /**
     * Relationship: Baby
     */
    public function baby()
    {
        return $this->belongsTo(Baby::class, 'baby_id');
    }

    /**
     * Relationship: Petugas Registrasi
     */
    public function petugasRegistrasi()
    {
        return $this->belongsTo(User::class, 'petugas_registrasi');
    }

    /**
     * Relationship: Petugas Vaksinasi
     */
    public function petugasVaksinasi()
    {
        return $this->belongsTo(User::class, 'petugas_vaksinasi');
    }

    /**
     * Relationship: Vaksin yang terdaftar
     */
    public function vaccines()
    {
        return $this->hasMany(ImmunizationVaccine::class, 'immunization_registration_id');
    }

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Filter by date
     */
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_registrasi', Carbon::today());
    }

    /**
     * Accessor: Total harga semua vaksin
     */
    public function getTotalHargaAttribute()
    {
        return $this->vaccines()->sum('harga') ?? 0;
    }

    /**
     * Accessor: Jumlah vaksin
     */
    public function getJumlahVaksinAttribute()
    {
        return $this->vaccines()->count();
    }

    /**
     * Static Method: Generate nomor antrian
     */
    public static function generateNomorAntrian()
    {
        $date = Carbon::today()->format('Ymd');
        $prefix = "IMU-{$date}-";
        
        $lastNumber = static::where('nomor_antrian', 'like', "{$prefix}%")
            ->orderBy('nomor_antrian', 'desc')
            ->first();

        if ($lastNumber) {
            $lastNum = (int) substr($lastNumber->nomor_antrian, -3);
            $newNum = str_pad($lastNum + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNum = '001';
        }

        return $prefix . $newNum;
    }

    /**
     * Check if completed
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if pending
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }
}
