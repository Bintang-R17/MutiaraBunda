<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;

/**
 * @property int $id
 * @property int|null $legacy_baby_id
 * @property string|null $nama
 * @property string|null $nama_kk
 * @property string|null $nama_ibu
 * @property string|null $nama_ayah
 * @property string|null $nik
 * @property string|null $nik_hash
 * @property string|null $nik_last4
 * @property string|null $alamat
 * @property string|null $dukuh
 * @property string|null $rt
 * @property string|null $rw
 * @property string|null $desa
 * @property string|null $kecamatan
 * @property string|null $kabupaten
 * @property string|null $no_telp
 * @property string|null $jenis_kelamin
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Pasien extends Model
{
    protected $table = 'pasien';
    protected $primaryKey = 'id';
    public $timestamps = true; // Enable timestamps untuk audit

    protected $fillable = [
        'legacy_baby_id',
        'nama',
        'nama_kk',
        'nama_ibu',
        'nama_ayah',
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
        'legacy_baby_id' => 'integer',
        'tanggal_lahir' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Atribut yang disembunyikan saat serialization (untuk keamanan)
     */
    protected $hidden = [
        'nik', // NIK tidak akan muncul di JSON response secara default
        'nik_hash',
        'nik_last4',
    ];

    /**
     * Relasi ke tabel tambah_data (history pemeriksaan)
     */
    public function pemeriksaan(): HasMany
    {
        return $this->hasMany(Pemeriksaan::class, 'id_pasien', 'id')
                    ->orderBy('tanggal_periksa', 'desc');
    }

    /**
     * Relasi ke visits (sistem bidan)
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class, 'patient_id', 'id')
                    ->orderBy('waktu_datang', 'desc');
    }

    /**
     * ENKRIPSI: Mutator untuk enkripsi NIK saat disimpan
     */
    public function setNikAttribute(mixed $value): void
    {
        $normalized = self::normalizeNik($value);

        if ($normalized !== '') {
            $this->attributes['nik'] = encrypt($normalized);
            $this->attributes['nik_hash'] = self::makeNikHash($normalized);
            $this->attributes['nik_last4'] = strlen($normalized) >= 4
                ? substr($normalized, -4)
                : null;
            
            // Log akses untuk audit trail
            $this->logNikAccess('CREATE/UPDATE', 'NIK dienkripsi dan disimpan');
        } else {
            $this->attributes['nik'] = null;
            $this->attributes['nik_hash'] = null;
            $this->attributes['nik_last4'] = null;
        }
    }

    /**
     * DEKRIPSI: Accessor untuk dekripsi NIK saat diakses
     */
    public function getNikAttribute(?string $value): ?string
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
    public function getNikMaskedAttribute(): string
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
    private function logNikAccess(string $action, string $description): void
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
                'request_url' => request()->url(),
                'timestamp' => now()->toDateTimeString(),
            ]);
        } catch (\Exception $e) {
            // Silent fail untuk logging agar tidak mengganggu operasi utama
        }
    }

    /**
     * Helper method untuk cek apakah user boleh akses NIK penuh
     */
    public function canAccessFullNik(): bool
    {
        $user = auth()->user();
        
        if (!$user) {
            return false;
        }

        // Role yang boleh akses NIK penuh
        $allowedRoles = ['petugas'];
        
        // Jika menggunakan role field di tabel users
        if (isset($user->role) && in_array($user->role, $allowedRoles)) {
            return true;
        }
        
        return false;
    }

    /**
     * Get NIK dengan role-based access control
     */
    public function getNikSecureAttribute(): string
    {
        if ($this->canAccessFullNik()) {
            return (string) $this->nik; // Full NIK (terdekripsi)
        }
        
        return $this->nik_masked; // Masked NIK
    }

    /**
     * Get umur pasien dalam tahun
     */
    public function getUmurAttribute(): int
    {
        if (empty($this->tanggal_lahir)) {
            return 0;
        }

        return \Carbon\Carbon::parse($this->tanggal_lahir)->age;
    }

    /**
     * Pasien boleh menerima imunisasi sampai usia 5 tahun (inklusif).
     */
    public function isEligibleForImmunization(): bool
    {
        if (empty($this->tanggal_lahir)) {
            return false;
        }

        return \Carbon\Carbon::parse($this->tanggal_lahir)->age <= 5;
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

    public static function normalizeNik($value): string
    {
        $value = is_string($value) ? $value : (string) $value;
        $digits = preg_replace('/\D+/', '', $value);

        return $digits ?? '';
    }

    public static function makeNikHash($value): ?string
    {
        $normalized = self::normalizeNik($value);

        if ($normalized === '') {
            return null;
        }

        return hash_hmac('sha256', $normalized, config('app.key'));
    }
}
