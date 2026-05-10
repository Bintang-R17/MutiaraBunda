<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * @property int $id
 * @property string $nama_bayi
 * @property string $jenis_kelamin
 * @property string $nama_ibu
 * @property string|null $nama_ayah
 * @property string $alamat
 * @property string|null $nik
 * @property string|null $nik_hash
 * @property string|null $nik_last4
 * @property string|null $dukuh
 * @property string|null $rt
 * @property string|null $rw
 * @property string|null $no_telp
 * @property string|null $golongan_darah
 * @property string|null $catatan
 * @property \Illuminate\Support\Carbon $tanggal_lahir
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Baby extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bayi',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_ibu',
        'nama_ayah',
        'alamat',
        'nik',
        'dukuh',
        'rt',
        'rw',
        'no_telp',
        'berat_lahir',
        'tinggi_lahir',
        'golongan_darah',
        'catatan',
    ];

    protected $hidden = [
        'nik',
        'nik_hash',
        'nik_last4',
    ];

    protected $casts = [
        'tanggal_lahir' => 'datetime',
        'berat_lahir' => 'decimal:2',
        'tinggi_lahir' => 'decimal:2',
        'nik' => 'encrypted',
    ];

    /**
     * Relationship: Immunization Registrations
     */
    public function immunizationRegistrations(): HasMany
    {
        return $this->hasMany(ImmunizationRegistration::class, 'baby_id');
    }

    /**
     * Accessor: Usia dalam bulan
     */
    public function getUsiaBulanAttribute(): int
    {
        return $this->tanggal_lahir->diffInMonths(Carbon::now());
    }

    /**
     * Accessor: Usia dalam tahun
     */
    public function getUsiaTahunAttribute(): int
    {
        return $this->tanggal_lahir->diffInYears(Carbon::now());
    }

    /**
     * Accessor: Usia format lengkap (X tahun Y bulan)
     */
    public function getUsiaLengkapAttribute(): string
    {
        $years = $this->tanggal_lahir->diffInYears(Carbon::now());
        $months = $this->tanggal_lahir->copy()->addYears($years)->diffInMonths(Carbon::now());
        
        if ($years > 0) {
            return $years . ' tahun ' . $months . ' bulan';
        } else {
            return $months . ' bulan';
        }
    }

    /**
     * Accessor: Jenis kelamin lengkap
     */
    public function getJenisKelaminLengkapAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Scope: Search by name
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $normalized = self::normalizeNik($term);

        return $query->where(function ($q) use ($term, $normalized) {
            $q->where('nama_bayi', 'like', "%{$term}%")
                ->orWhere('nama_ibu', 'like', "%{$term}%")
                ->orWhere('nama_ayah', 'like', "%{$term}%");

            if ($normalized !== '') {
                if (strlen($normalized) === 16) {
                    $q->orWhere('nik_hash', self::makeNikHash($normalized));
                } elseif (strlen($normalized) === 4) {
                    $q->orWhere('nik_last4', $normalized);
                }
            }
        });
    }

    /**
     * Check if baby is eligible for immunization (< 5 years)
     */
    public function isEligibleForImmunization(): bool
    {
        return $this->usia_tahun < 5;
    }

    public function setNikAttribute($value): void
    {
        $normalized = self::normalizeNik($value);

        if ($normalized !== '') {
            $this->attributes['nik'] = encrypt($normalized);
            $this->attributes['nik_hash'] = self::makeNikHash($normalized);
            $this->attributes['nik_last4'] = strlen($normalized) >= 4
                ? substr($normalized, -4)
                : null;
        } else {
            $this->attributes['nik'] = null;
            $this->attributes['nik_hash'] = null;
            $this->attributes['nik_last4'] = null;
        }
    }

    public function getNikMaskedAttribute(): string
    {
        $nik = $this->nik;

        if (!empty($nik) && strlen($nik) >= 6) {
            return substr($nik, 0, 3) . str_repeat('*', strlen($nik) - 6) . substr($nik, -3);
        }

        return '****';
    }

    public function canAccessFullNik(): bool
    {
        $user = auth()->user();

        if (!$user) {
            return false;
        }

        return isset($user->role) && $user->role === 'petugas';
    }

    public function getNikSecureAttribute(): string
    {
        return $this->canAccessFullNik() ? (string) $this->nik : $this->nik_masked;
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
