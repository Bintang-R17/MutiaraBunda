<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Pasien extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'id';
    public $timestamps = true; // Enable timestamps untuk audit

    protected $fillable = [
        'nama',
        'nama_kk',
        'nik',
        'alamat',
        'dukuh',
        'rt',
        'rw',
        'desa',
        'kecamatan',
        'kabupaten',
        'no_telp',
        'tanggal_lahir',
        'jenis_kelamin',
    ];

    /**
     * Atribut yang akan di-cast
     */
    protected $casts = [
        'tanggal_lahir' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Atribut yang disembunyikan saat serialization (untuk keamanan)
     */
    protected $hidden = [
        'nik', // NIK tidak akan muncul di JSON response secara default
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
     * ENKRIPSI: Mutator untuk enkripsi NIK saat disimpan
     */
    public function setNikAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['nik'] = encrypt($value);
            
            // Log akses untuk audit trail
            $this->logNikAccess('CREATE/UPDATE', 'NIK dienkripsi dan disimpan');
        } else {
            $this->attributes['nik'] = null;
        }
    }

    /**
     * DEKRIPSI: Accessor untuk dekripsi NIK saat diakses
     */
    public function getNikAttribute($value)
    {
        if (!empty($value)) {
            try {
                $decrypted = decrypt($value);
                
                // Log akses untuk audit trail
                $this->logNikAccess('READ', 'NIK didekripsi dan diakses');
                
                return $decrypted;
            } catch (\Exception $e) {
                Log::error('Gagal dekripsi NIK untuk pasien ID: ' . $this->id);
                return null;
            }
        }
        return null;
    }

    /**
     * MASKING: Accessor untuk NIK yang di-mask (untuk tampilan UI)
     * Contoh: 330***********164
     */
    public function getNikMaskedAttribute()
    {
        $nik = $this->nik; // Ini akan trigger dekripsi
        
        if (!empty($nik) && strlen($nik) >= 6) {
            return substr($nik, 0, 3) . str_repeat('*', strlen($nik) - 6) . substr($nik, -3);
        }
        
        return '****';
    }

    /**
     * AUDIT TRAIL: Log setiap akses ke NIK
     */
    private function logNikAccess($action, $description)
    {
        try {
            // Kita log detail untuk mempermudah monitoring tanpa merubah database
            Log::channel('single')->info('NIK_PII_LOG: ' . $action, [
                'event' => 'nik_sensitive_data_accessed',
                'action' => $action,
                'pasien_id' => $this->id ?? 'NEW',
                'pasien_nama' => $this->nama ?? 'N/A',
                'user_id' => auth()->id() ?? 'SYSTEM',
                'user_name' => auth()->user()->username ?? 'SYSTEM',
                'ip_address' => request()->ip() ?? 'CLI',
                'user_agent' => request()->userAgent() ?? 'N/A',
                'description' => $description,
                'request_url' => request()->fullUrl(),
                'timestamp' => now()->toDateTimeString(),
            ]);
        } catch (\Exception $e) {
            // Silent fail untuk logging agar tidak mengganggu operasi utama
        }
    }

    /**
     * Helper method untuk cek apakah user boleh akses NIK penuh
     */
    public function canAccessFullNik()
    {
        $user = auth()->user();
        
        if (!$user) {
            return false;
        }

        // Role yang boleh akses NIK penuh
        $allowedRoles = ['admin', 'doctor', 'nurse', 'staff'];
        
        // Jika menggunakan role field di tabel users
        if (isset($user->role) && in_array($user->role, $allowedRoles)) {
            return true;
        }
        
        return false;
    }

    /**
     * Get NIK dengan role-based access control
     */
    public function getNikSecureAttribute()
    {
        if ($this->canAccessFullNik()) {
            return $this->nik; // Full NIK (terdekripsi)
        }
        
        return $this->nik_masked; // Masked NIK
    }

    /**
     * Get umur pasien dalam tahun
     */
    public function getUmurAttribute(): int
    {
        return \Carbon\Carbon::parse($this->tanggal_lahir)->age;
    }

    /**
     * Get umur pasien dalam format lengkap (Tahun + Bulan)
     * Format: "17 Tahun 6 Bulan" atau "8 Bulan" jika < 1 tahun
     */
    public function getUmurLengkapAttribute(): string
    {
        $tanggalLahir = \Carbon\Carbon::parse($this->tanggal_lahir);
        $now = \Carbon\Carbon::now();
        
        $tahun = $tanggalLahir->diffInYears($now);
        $bulan = $tanggalLahir->copy()->addYears($tahun)->diffInMonths($now);
        
        if ($tahun > 0) {
            return $tahun . ' Tahun ' . $bulan . ' Bulan';
        } else {
            $totalBulan = $tanggalLahir->diffInMonths($now);
            return $totalBulan . ' Bulan';
        }
    }
}
