# 🚀 NIK Security - Quick Reference

## 📖 Cara Menggunakan Fitur NIK Security

### 1. Mengambil NIK dari Database

```php
// ❌ JANGAN pakai ini di UI public
$nik = $pasien->nik; // Output: "3201234567891234" (Full NIK, terdekripsi)

// ✅ GUNAKAN ini untuk tampilan UI
$nik = $pasien->nik_masked; // Output: "3201***********34"

// ✅ GUNAKAN ini untuk role-based display
$nik = $pasien->nik_secure;
// Output: Full NIK jika authorized, Masked jika tidak
```

---

### 2. Simpan Data Pasien (CREATE)

```php
// NIK otomatis dienkripsi
$pasien = new Pasien();
$pasien->nama = 'John Doe';
$pasien->nik = '3201234567891234'; // Akan dienkripsi otomatis
$pasien->save();
```

---

### 3. Update Data Pasien

```php
// NIK otomatis dienkripsi ulang jika berubah
$pasien = Pasien::find(1);
$pasien->nik = '3201987654321098'; // Akan dienkripsi ulang
$pasien->save();
```

---

### 4. Tampilkan di Blade Template

```blade
{{-- Untuk list/index --}}
{{ $pasien->nik_masked }}

{{-- Untuk detail dengan role-based --}}
{{ $pasien->nik_secure }}

{{-- Cek apakah user boleh lihat NIK penuh --}}
@if($pasien->canAccessFullNik())
    <strong>NIK:</strong> {{ $pasien->nik }}
@else
    <strong>NIK:</strong> {{ $pasien->nik_masked }}
@endif
```

---

### 5. API Response

```php
// ✅ API Public (masked)
return response()->json([
    'nik' => $pasien->nik_masked
]);

// ✅ API dengan Middleware (full)
return response()->json([
    'nik' => $pasien->nik // Full NIK untuk authorized user
]);
```

---

### 6. Proteksi Route dengan Middleware

```php
// routes/web.php atau routes/api.php
Route::get('/pasien/{id}/full-data', [PasienController::class, 'show'])
    ->middleware(['auth', 'check.nik.access']);
// Hanya role: admin, doctor, nurse, staff yang bisa akses
```

---

### 7. Validasi Form NIK

```php
$request->validate([
    'nik' => 'nullable|string|size:16|unique:pasien,nik'
]);

// Note: Validasi unique akan tetap bekerja karena Laravel
// bandingkan nilai terenkripsi di database
```

---

### 8. Search Pasien by NIK

```php
// ⚠️ Warning: Ini tidak efisien untuk data besar
$nikSearch = '3201234567891234';
$pasien = Pasien::all()->filter(function($p) use ($nikSearch) {
    return $p->nik === $nikSearch;
})->first();

// ✅ Alternatif: Gunakan hashing untuk search (advanced)
// Implementasi: tambah kolom nik_hash di migration
```

---

## 🔐 Role Access Matrix

| Role         | NIK Access   | Middleware Required |
| ------------ | ------------ | ------------------- |
| admin        | ✅ Full      | ❌ No               |
| doctor       | ✅ Full      | ❌ No               |
| nurse        | ✅ Full      | ❌ No               |
| staff        | ✅ Full      | ❌ No               |
| receptionist | ⚠️ Masked    | ✅ Yes              |
| guest        | ❌ No Access | ✅ Yes              |

---

## 📝 Accessor & Mutator Summary

| Property              | Type     | Return           | Keterangan                            |
| --------------------- | -------- | ---------------- | ------------------------------------- |
| `$pasien->nik`        | Accessor | String (Full)    | NIK terdekripsi penuh                 |
| `$pasien->nik_masked` | Accessor | String (Masked)  | Format: `3201***********34`           |
| `$pasien->nik_secure` | Accessor | String (Dynamic) | Full atau Masked berdasarkan role     |
| `canAccessFullNik()`  | Method   | Boolean          | Cek apakah user boleh akses NIK penuh |

---

## 🛡️ Security Checklist

### ✅ DO (Lakukan)

- [x] Gunakan `nik_masked` untuk list/index view
- [x] Gunakan `nik_secure` untuk detail view
- [x] Proteksi route export/print dengan middleware
- [x] Log setiap akses NIK (otomatis di model)
- [x] Backup `APP_KEY` dengan aman
- [x] Validasi role sebelum tampilkan NIK penuh
- [x] Gunakan HTTPS di production

### ❌ DON'T (Jangan)

- [ ] Tampilkan NIK penuh di public page
- [ ] Log NIK dalam plain text
- [ ] Share APP_KEY di git repository
- [ ] Ubah APP_KEY setelah ada data production
- [ ] Kirim NIK via email/SMS tanpa enkripsi
- [ ] Tampilkan NIK di error message

---

## 🔧 Troubleshooting

### Problem: "Unable to decrypt data"

**Penyebab:** `APP_KEY` berubah atau tidak sama dengan saat enkripsi  
**Solusi:** Restore APP_KEY dari backup

### Problem: NIK tidak ter-mask dengan benar

**Penyebab:** NIK kurang dari 6 karakter atau null  
**Solusi:** Validasi input NIK harus 16 karakter

### Problem: User dengan role 'staff' tidak bisa akses NIK

**Penyebab:** Middleware belum didaftarkan atau role tidak sesuai  
**Solusi:** Cek `app/Http/Kernel.php` dan pastikan role di database benar

### Problem: Search by NIK tidak berhasil

**Penyebab:** NIK terenkripsi, tidak bisa search langsung  
**Solusi:** Pakai filter manual atau implementasi hashing

---

## 📚 File yang Dimodifikasi

| File                                                            | Fungsi                                     |
| --------------------------------------------------------------- | ------------------------------------------ |
| `database/migrations/2025_01_01_000000_create_pasien_table.php` | Migration dengan field NIK (text type)     |
| `app/Models/Pasien.php`                                         | Model dengan enkripsi, masking, role check |
| `app/Http/Middleware/CheckNikAccess.php`                        | Middleware untuk proteksi akses NIK        |
| `app/Http/Kernel.php`                                           | Register middleware                        |
| `app/Http/Controllers/PasienSecureController.php`               | Contoh implementasi controller             |
| `resources/views/pasien/show-secure-example.blade.php`          | Contoh implementasi Blade template         |

---

## 🎯 Testing Commands

```bash
# 1. Test migration
php artisan migrate:fresh

# 2. Test enkripsi di Tinker
php artisan tinker
>>> $p = new App\Models\Pasien();
>>> $p->nama = 'Test';
>>> $p->nik = '3201234567891234';
>>> $p->alamat = 'Test';
>>> $p->no_telp = '08123456789';
>>> $p->tanggal_lahir = '1990-01-01';
>>> $p->jenis_kelamin = 'L';
>>> $p->save();
>>> $p->nik; // Harus return "3201234567891234" (terdekripsi)
>>> $p->nik_masked; // Harus return "3201***********34"

# 3. Lihat log audit trail
Get-Content storage/logs/laravel.log -Tail 20 | Select-String "NIK Access"

# 4. Test role access
>>> $user = App\Models\User::first();
>>> auth()->login($user);
>>> $p = App\Models\Pasien::first();
>>> $p->canAccessFullNik(); // Should return true/false based on role
```

---

## 📞 Support

Jika ada pertanyaan atau masalah:

1. Baca `NIK_SECURITY_GUIDE.md` untuk dokumentasi lengkap
2. Cek contoh di `PasienSecureController.php`
3. Lihat audit log di `storage/logs/laravel.log`

---

**Last Updated:** 17 Februari 2026
