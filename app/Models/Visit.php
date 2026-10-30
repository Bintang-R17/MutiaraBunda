<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property int|null $legacy_registration_id
 * @property int $patient_id
 * @property int|null $bidan_id
 * @property string $jenis_kunjungan
 * @property \Illuminate\Support\Carbon|string|null $waktu_datang
 * @property \Illuminate\Support\Carbon|string|null $waktu_selesai
 * @property string|null $catatan_singkat
 * @property string|null $status
 */
class Visit extends Model
{
    protected $fillable = [
        'legacy_registration_id',
        'patient_id',
        'bidan_id',
        'jenis_kunjungan',
        'waktu_datang',
        'waktu_selesai',
        'catatan_singkat',
        'status',
    ];

    protected $casts = [
        'legacy_registration_id' => 'integer',
        'waktu_datang' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Relasi ke Pasien
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'patient_id');
    }

    /**
     * Relasi ke User (Bidan)
     */
    public function bidan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'bidan_id');
    }

    /**
     * Polymorphic relationship - get specific record based on jenis_kunjungan
     */
    public function record()
    {
        return match($this->jenis_kunjungan) {
            'hamil' => $this->pregnancyRecord(),
            'anak' => $this->childRecord(),
            'imunisasi' => $this->immunizationRecord(),
            'umum' => $this->generalRecord(),
            'kb' => $this->kbRecord(),
            default => null,
        };
    }

    /**
     * Relasi ke Pregnancy Record
     */
    public function pregnancyRecord(): HasOne
    {
        return $this->hasOne(PregnancyRecord::class);
    }

    /**
     * Relasi ke Child Record
     */
    public function childRecord(): HasOne
    {
        return $this->hasOne(ChildRecord::class);
    }

    /**
     * Relasi ke Immunization Record (satu kunjungan bisa berisi beberapa vaksin)
     */
    public function immunizationRecords(): HasMany
    {
        return $this->hasMany(ImmunizationRecord::class);
    }

    /**
     * Relasi kompatibilitas untuk data lama yang hanya menyimpan satu vaksin.
     */
    public function immunizationRecord(): HasOne
    {
        return $this->hasOne(ImmunizationRecord::class)->orderBy('id');
    }

    /**
     * Relasi ke General Record
     */
    public function generalRecord(): HasOne
    {
        return $this->hasOne(GeneralRecord::class);
    }

    /**
     * Relasi ke Pemeriksaan Medis (tambah_data)
     * Satu kunjungan bisa punya satu pemeriksaan medis dengan resep obat
     */
    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'visit_id');
    }

    public function kbRecord()
    {
        return $this->hasOne(KbRecord::class);
    }
    
    /**
     * Scope untuk filter berdasarkan jenis kunjungan
     */
    public function scopeJenis($query, string $jenis)
    {
        return $query->where('jenis_kunjungan', $jenis);
    }

    /**
     * Scope untuk kunjungan hari ini
     */
    public function scopeToday($query)
    {
        return $query->whereDate('waktu_datang', today());
    }

    /**
     * Get durasi kunjungan dalam menit
     */
    public function getDurationAttribute(): ?int
    {
        if (!$this->waktu_selesai) {
            return null;
        }
        
        return $this->waktu_datang->diffInMinutes($this->waktu_selesai);
    }

    
}
