# 🔐 Panduan Keamanan NIK Pasien

## Implementasi Fitur Keamanan

Sistem ini telah diimplementasikan dengan 4 layer keamanan untuk melindungi data NIK pasien:

### ✅ 1. Enkripsi Database Level (Laravel Encryption)

**Cara Kerja:**

- NIK otomatis **dienkripsi** saat disimpan ke database
- NIK otomatis **didekripsi** saat diakses dari database
- Menggunakan `APP_KEY` di file `.env` sebagai kunci enkripsi

**Contoh Penggunaan:**

```php
// CREATE - Otomatis terenkripsi
$pasien = new Pasien();
$pasien->nama = 'John Doe';
$pasien->nik = '3201234567891234'; // Akan dienkripsi otomatis
$pasien->save();

// READ - Otomatis terdekripsi
$pasien = Pasien::find(1);
echo $pasien->nik; // Output: 3201234567891234 (terdekripsi)
```

**⚠️ PENTING:**

- Jangan pernah ubah `APP_KEY` di production setelah ada data!
- Backup `APP_KEY` dengan aman - jika hilang, data tidak bisa didekripsi!

---

### ✅ 2. Masking NIK untuk Tampilan UI

**Cara Kerja:**

- NIK penuh tidak ditampilkan di interface
- Hanya 4 digit awal + asterisk + 2 digit akhir

**Contoh Penggunaan:**

```php
// Di Blade Template
{{ $pasien->nik_masked }}
// Output: 3201***********34

// Di Controller
return response()->json([
    'nama' => $pasien->nama,
    'nik' => $pasien->nik_masked, // Tampilkan yang masked
]);
```

**Format Masking:**

- NIK: `3201234567891234`
- Tampil: `3201***********34`

---

### ✅ 3. Role-Based Access Control (RBAC)

**Cara Kerja:**

- Hanya role tertentu yang boleh akses NIK penuh
- User lain hanya bisa lihat NIK yang di-mask

**Role yang Diizinkan:**

- ✅ `admin` - Akses penuh
- ✅ `doctor` - Akses penuh
- ✅ `nurse` - Akses penuh
- ✅ `staff` - Akses penuh
- ❌ `receptionist` - Hanya akses masked (jika ada)
- ❌ Role lain - Tidak bisa akses

**Contoh Penggunaan:**

```php
// Cek akses user
if ($pasien->canAccessFullNik()) {
    echo $pasien->nik; // NIK penuh
} else {
    echo $pasien->nik_masked; // NIK ter-mask
}

// Atau gunakan accessor
echo $pasien->nik_secure;
// Output: NIK penuh jika authorized, masked jika tidak
```

**Setup di Controller:**

```php
// Proteksi route dengan middleware
Route::get('/pasien/{id}/full-data', [PasienController::class, 'showFullData'])
    ->middleware(['auth', 'check.nik.access']);
```

---

### ✅ 4. Audit Trail Logging

**Cara Kerja:**

- Setiap akses NIK dicatat di log file
- Mencatat: user, waktu, IP address, action

**Log Location:**

```
storage/logs/laravel.log
```

**Format Log:**

```json
{
    "action": "READ",
    "pasien_id": 123,
    "pasien_nama": "John Doe",
    "user_id": 5,
    "user_name": "dr.smith",
    "ip_address": "192.168.1.100",
    "description": "NIK didekripsi dan diakses",
    "timestamp": "2026-02-17 10:30:45"
}
```

**Monitoring Akses:**

```bash
# Lihat log akses NIK
php artisan tail storage/logs/laravel.log | grep "NIK Access"

# Di PowerShell
Get-Content storage/logs/laravel.log -Tail 50 | Select-String "NIK Access"
```

---

## 📋 Checklist Setup

### 1. **Update Migration**

```bash
php artisan migrate:fresh --seed
```

### 2. **Register Middleware** (di `app/Http/Kernel.php`)

```php
protected $middlewareAliases = [
    // ... middleware lain
    'check.nik.access' => \App\Http\Middleware\CheckNikAccess::class,
];
```

### 3. **Setup APP_KEY** (jika belum ada)

```bash
php artisan key:generate
```

### 4. **Backup APP_KEY**

- Copy value `APP_KEY` dari `.env`
- Simpan di tempat aman (password manager, vault, dll)
- Jika hilang, semua NIK tidak bisa didekripsi!

---

## 🎯 Best Practices

### DO ✅

- Gunakan `$pasien->nik_masked` untuk tampilan UI
- Gunakan `$pasien->nik_secure` untuk API response
- Selalu cek role sebelum tampilkan NIK penuh
- Monitor log secara berkala untuk deteksi akses mencurigakan
- Backup database dan `APP_KEY` secara teratur

### DON'T ❌

- Jangan tampilkan NIK penuh di list view
- Jangan kirim NIK penuh lewat email/SMS
- Jangan log NIK dalam plain text
- Jangan share `APP_KEY` ke public repository
- Jangan ubah `APP_KEY` setelah ada data production

---

## 🚨 Emergency Recovery

### Jika APP_KEY Hilang:

**Tidak ada cara untuk recover NIK yang sudah dienkripsi!**

Solusi:

1. Restore dari backup database yang memiliki APP_KEY sama
2. Atau minta pasien isi ulang data NIK

### Jika Database Bocor:

1. NIK masih aman karena terenkripsi
2. Segera ganti `APP_KEY` (data lama tidak bisa didekripsi)
3. Re-enkripsi ulang semua data dengan key baru
4. Notifikasi pasien sesuai UU PDP

---

## 📊 Statistik Keamanan

| Fitur             | Status   | Level Keamanan |
| ----------------- | -------- | -------------- |
| Enkripsi Database | ✅ Aktif | HIGH           |
| Masking UI        | ✅ Aktif | MEDIUM         |
| Role-Based Access | ✅ Aktif | HIGH           |
| Audit Trail       | ✅ Aktif | MEDIUM         |
| **Overall**       | ✅       | **HIGH**       |

---

## 🔗 Referensi

- [UU PDP Indonesia](https://www.kominfo.go.id/content/detail/45094/undang-undang-pelindungan-data-pribadi)
- [Laravel Encryption Docs](https://laravel.com/docs/encryption)
- [OWASP Data Protection](https://owasp.org/www-project-top-ten/)

---

**Terakhir Update:** 17 Februari 2026
