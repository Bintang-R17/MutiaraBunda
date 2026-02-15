# 🎓 TUTORIAL STRESS TEST UNTUK PEMULA

## 📖 Apa itu Stress Testing?

**Stress Testing** adalah cara untuk menguji aplikasi Anda dengan data dalam jumlah BESAR (ribuan/jutaan records) untuk:

- 🔍 **Menemukan bagian yang lambat** dalam aplikasi
- 📊 **Mengukur seberapa cepat** query database
- 🐛 **Menemukan bug** yang hanya muncul dengan data banyak
- ⚡ **Optimasi performa** sebelum aplikasi dipakai pengguna real

### Analogi Sederhana:

Seperti **test drive mobil**. Mobil mungkin bagus di toko (dengan data sedikit), tapi bagaimana performanya di jalan tol dengan penuh penumpang dan barang (dengan data banyak)? 🚗

---

## 🎯 APA YANG AKAN KITA LAKUKAN?

### Step-by-step Plan:

```
1. Cek kondisi database sekarang (berapa data?)
   ⬇️
2. Buat data test 25,000 pasien (otomatis pakai script)
   ⬇️
3. Test performa aplikasi (seberapa cepat?)
   ⬇️
4. Tambahkan "turbo" ke database (index optimization)
   ⬇️
5. Test lagi - lihat peningkatannya!
   ⬇️
6. Bersihkan data test
```

**Total waktu:** ~10-15 menit  
**Level kesulitan:** ⭐ Mudah (tinggal copy-paste command)

---

## ✅ PERSIAPAN (2 MENIT)

### 1. Pastikan Laragon Nyala

- Buka **Laragon**
- Pastikan ada tanda **hijau** di Apache dan MySQL
- Jika belum hijau, klik **Start All**

### 2. Buka Terminal Laragon

- Klik kanan icon **Laragon** di system tray (pojok kanan bawah)
- Pilih **Terminal** atau **Cmder**
- Terminal akan terbuka di folder project Anda

**⚠️ PENTING:** Jangan pakai PowerShell biasa! Pakai **Laragon Terminal**.  
**📖 Kenapa?** Baca: [SETUP_WINDOWS.md](SETUP_WINDOWS.md) untuk panduan lengkap

### 3. Cek PHP dan Database

Ketik command ini untuk memastikan semuanya OK:

```bash
php artisan --version
```

✅ Jika muncul "Laravel Framework 10.x.x" → OK!  
❌ Jika error "php is not recognized" → Baca [SETUP_WINDOWS.md](SETUP_WINDOWS.md)  
❌ Jika error lain → Restart Laragon

---

## 🚀 LANGKAH 1: CEK STATUS AWAL (1 MENIT)

### Command:

```bash
php artisan stress:test status
```

### Apa yang terjadi?

Command ini akan menampilkan **berapa data** yang ada sekarang di database Anda.

### Contoh Output:

```
📊 Status Database:
+-----------------+------------------+
| Tabel           | Jumlah Records   |
+-----------------+------------------+
| Pasien          | 15               |
| Pemeriksaan     | 23               |
| Visits          | 8                |
| Users           | 3                |
| Total Records   | 49               |
| Database Size   | 2.5 MB           |
+-----------------+------------------+
```

### 📝 TUGAS:

**Catat angka ini!** Nanti kita akan bandingkan dengan setelah stress test.

```
Jumlah Pasien SEBELUM test: _______
Database Size SEBELUM test: _______
```

---

## 🏗️ LANGKAH 2: GENERATE DATA TEST (2-3 MENIT)

### Command:

```bash
php artisan stress:test run
```

### Apa yang terjadi?

Script akan **otomatis membuat**:

- 📝 25,000 data Pasien (nama, alamat, dll - semua random realistic)
- 📝 50,000 data Pemeriksaan
- 📝 30,000 data Kunjungan

**Total: 105,000 records!** 🎉

### Proses yang Akan Anda Lihat:

```
🚀 Memulai Stress Test Seeder - 25,000 data...

Ini akan menambahkan 105,000+ records ke database. Lanjutkan? (yes/no) [yes]:
```

**👉 KETIK:** `yes` lalu Enter

```
📝 Membuat 25,000 data pasien...
 25/25 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%
✅ Selesai membuat pasien dalam 15.45 detik

📝 Membuat 50,000 data pemeriksaan...
 50/50 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%
✅ Selesai membuat pemeriksaan dalam 28.67 detik

📝 Membuat 30,000 data kunjungan...
 30/30 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%
✅ Selesai membuat kunjungan dalam 18.23 detik

✅ Stress test selesai!
⏱️  Waktu: 62.35 detik
💾 Memory: 128.5 MB
```

### ⏳ Tunggu Proses Selesai

- **JANGAN tutup terminal** selama proses berjalan
- Progress bar akan menunjukkan kemajuan
- Biasanya selesai dalam 1-2 menit

### 🎉 Selesai!

Setelah muncul "Stress test selesai!", Anda sudah punya **105,000 data test**!

---

## 📊 LANGKAH 3: CEK STATUS SETELAH GENERATE (30 DETIK)

### Command:

```bash
php artisan stress:test status
```

### Contoh Output Sekarang:

```
📊 Status Database:
+-----------------+------------------+
| Tabel           | Jumlah Records   |
+-----------------+------------------+
| Pasien          | 25,015           | ← Naik banyak!
| Pemeriksaan     | 50,023           | ← Naik banyak!
| Visits          | 30,008           | ← Naik banyak!
| Users           | 3                |
| Total Records   | 105,049          | ← WOW!
| Database Size   | 487.5 MB         | ← Dari 2.5 MB jadi 487 MB!
+-----------------+------------------+

⚠️  Rekomendasi: Gunakan pagination dan indexing untuk performa optimal
💡 Tips Optimasi:
   1. Tambahkan index: php artisan stress:optimize add
   2. Gunakan eager loading untuk relations
   3. Cache hasil query yang sering diakses
```

### 📝 TUGAS:

**Catat angka ini!**

```
Jumlah Pasien SETELAH test: _______
Database Size SETELAH test: _______
Peningkatan: _______ kali lipat!
```

---

## 🔬 LANGKAH 4: TEST PERFORMA TANPA OPTIMASI (1 MENIT)

Sekarang kita akan **mengukur seberapa cepat** aplikasi dengan data sebanyak ini.

### Command:

```bash
php artisan stress:benchmark all
```

### Apa yang terjadi?

Script akan menjalankan berbagai test:

1. **Basic Queries** - Query sederhana (count, get, find)
2. **Pagination** - Test dengan berbagai jumlah data per halaman
3. **Search** - Test pencarian data
4. **Relations** - Test join antar tabel

### Contoh Output:

```
🏃 Memulai Benchmark Testing...
📊 Testing dengan 25015 pasien

🔍 Test 1: Basic Queries
+---------------------------+---------+----------+
| Query                     | Records | Time     |
+---------------------------+---------+----------+
| Count All Pasien          | 25015   | 234.56ms | ← LAMBAT!
| Get 100 Pasien            | 100     | 156.78ms | ← LAMBAT!
| Find by ID                | 1       | 2.10ms   | ← Cepat
| Where (Gender=L) 100      | 100     | 189.45ms | ← LAMBAT!
+---------------------------+---------+----------+

📄 Test 2: Pagination
+---------------+-------+----------+
| Page Size     | Total | Time     |
+---------------+-------+----------+
| 100 per page  | 25015 | 298.90ms | ← LAMBAT!
| 500 per page  | 25015 | 867.34ms | ← SANGAT LAMBAT!
+---------------+-------+----------+

🔎 Test 3: Search Operations
+-------------------+-------+----------+
| Search Type       | Found | Time     |
+-------------------+-------+----------+
| LIKE Search (nama)| 87    | 1234.56ms| ← SANGAT LAMBAT!
| Date Range        | 100   | 456.78ms | ← LAMBAT!
+-------------------+-------+----------+
```

### 📝 TUGAS:

**CATAT waktu yang LAMBAT!** Kita akan bandingkan nanti.

```
Count All Pasien SEBELUM optimasi: _______ ms
Search LIKE SEBELUM optimasi: _______ ms
Pagination 100 SEBELUM optimasi: _______ ms
```

### 🤔 Kenapa Lambat?

Karena database belum dioptimasi! Seperti mencari buku di perpustakaan yang **belum ada katalognya** - harus cek satu-satu! 📚❌

---

## ⚡ LANGKAH 5: OPTIMASI DATABASE (30 DETIK)

Sekarang kita akan tambahkan **"turbo"** ke database dengan menambahkan **INDEX**.

### Apa itu Index?

**Index** seperti **katalog** di perpustakaan atau **daftar isi** di buku.  
Membuat pencarian data jadi **SUPER CEPAT**! ⚡

### Command:

```bash
php artisan stress:optimize add
```

### Output:

```
🔧 Menambahkan indexes untuk optimasi...

✅ Added: pasien.idx_nama
✅ Added: pasien.idx_tanggal_lahir
✅ Added: pasien.idx_jenis_kelamin
✅ Added: tambah_data.idx_id_pasien
✅ Added: tambah_data.idx_tanggal_periksa
✅ Added: visits.idx_patient_id
✅ Added: visits.idx_waktu_datang
... dan 6 lagi

✅ Selesai! 13 indexes ditambahkan
⏱️  Waktu: 3.45 detik
```

### 🎉 Database Sudah Dioptimasi!

Sekarang database punya "katalog" untuk cari data lebih cepat!

---

## 🚀 LANGKAH 6: TEST LAGI SETELAH OPTIMASI (1 MENIT)

Mari kita test lagi dan lihat **PERBEDAANNYA**!

### Command:

```bash
php artisan stress:benchmark all
```

### Contoh Output SETELAH Optimasi:

```
🏃 Memulai Benchmark Testing...
📊 Testing dengan 25015 pasien

🔍 Test 1: Basic Queries
+---------------------------+---------+----------+
| Query                     | Records | Time     |
+---------------------------+---------+----------+
| Count All Pasien          | 25015   | 45.32ms  | ← 5X LEBIH CEPAT! 🚀
| Get 100 Pasien            | 100     | 12.15ms  | ← 13X LEBIH CEPAT! 🚀
| Find by ID                | 1       | 2.10ms   | ← Tetap cepat
| Where (Gender=L) 100      | 100     | 15.67ms  | ← 12X LEBIH CEPAT! 🚀
+---------------------------+---------+----------+

📄 Test 2: Pagination
+---------------+-------+----------+
| Page Size     | Total | Time     |
+---------------+-------+----------+
| 100 per page  | 25015 | 45.12ms  | ← 6X LEBIH CEPAT! 🚀
| 500 per page  | 25015 | 178.90ms | ← 5X LEBIH CEPAT! 🚀
+---------------+-------+----------+

🔎 Test 3: Search Operations
+-------------------+-------+----------+
| Search Type       | Found | Time     |
+-------------------+-------+----------+
| LIKE Search (nama)| 87    | 125.45ms | ← 10X LEBIH CEPAT! 🚀
| Date Range        | 100   | 67.89ms  | ← 7X LEBIH CEPAT! 🚀
+-------------------+-------+----------+

🔗 Test 4: Relations & Joins
+---------------------------+----------------+---------+
| Relation Test             | Queries/Records| Time    |
+---------------------------+----------------+---------+
| Without Eager Loading (10)| 11            | 156.78ms|
| With Eager Loading (10)   | 2             | 25.34ms |
+---------------------------+----------------+---------+

💡 Eager loading 83.84% lebih cepat!
```

### 📝 TUGAS:

**Bandingkan dengan hasil sebelumnya!**

```
                          SEBELUM      SETELAH      PENINGKATAN
Count All Pasien:         _____ ms  →  _____ ms  →  ____ X lebih cepat
Search LIKE:              _____ ms  →  _____ ms  →  ____ X lebih cepat
Pagination 100:           _____ ms  →  _____ ms  →  ____ X lebih cepat
```

### 🎉 AMAZING!

Biasanya **5-15X lebih cepat** setelah optimasi! Inilah kekuatan INDEX! ⚡

---

## 🧹 LANGKAH 7: BERSIHKAN DATA TEST (30 DETIK)

Setelah selesai testing, kita harus **bersihkan data test** agar tidak mengganggu development.

### Command:

```bash
php artisan stress:test clean
```

### Output:

```
🗑️  Membersihkan data stress test...

Ini akan menghapus semua data test. Yakin? (yes/no) [no]:
```

**👉 KETIK:** `yes` lalu Enter

```
Menghapus visits...
Menghapus pemeriksaan...
Menghapus pasien...

✅ Data berhasil dihapus!
📊 Dihapus:
   - Pasien: 25015
   - Pemeriksaan: 50023
   - Visits: 30008
⏱️  Waktu: 2.34 detik
```

### Cek Lagi Status:

```bash
php artisan stress:test status
```

**Database akan kembali seperti semula!** ✅

---

## 📊 HASIL PEMBELAJARAN

### Apa yang Sudah Anda Pelajari?

1. ✅ **Cara membuat data test dalam jumlah besar** (105,000 records)
2. ✅ **Cara mengukur performa aplikasi** dengan benchmark
3. ✅ **Cara menemukan bottleneck** (bagian yang lambat)
4. ✅ **Cara optimasi database** dengan indexes
5. ✅ **Cara membandingkan before/after** optimization

### Temuan Penting:

| Aspek                    | Insight                                         |
| ------------------------ | ----------------------------------------------- |
| **Data banyak = Lambat** | Tanpa optimasi, query bisa 10-20X lebih lambat! |
| **Index = Turbo**        | Dengan index, query jadi 5-15X lebih cepat!     |
| **N+1 Problem**          | Eager loading bisa 80%+ lebih cepat!            |
| **Pagination**           | Jangan muat terlalu banyak data sekaligus       |

---

## 🎓 NEXT STEPS: APPLY KE PROJECT REAL

### 1. Test Halaman Pasien

Buka browser dan test:

- List Pasien: `http://localhost/mutiara-bunda/pasien`
- Apakah loading cepat? Berapa lama?
- Pagination responsive?

### 2. Monitor Query

Install Laravel Debugbar untuk lihat query:

```bash
composer require barryvdh/laravel-debugbar --dev
```

Refresh halaman web → Akan muncul **debugbar** di bawah  
Klik **Queries** → Lihat berapa query dan berapa lama

### 3. Optimize Code

Jika menemukan **N+1 Problem**:

❌ **BEFORE (Slow):**

```php
$pasien = Pasien::all();
foreach($pasien as $p) {
    echo $p->pemeriksaan->count(); // Query untuk setiap pasien!
}
```

✅ **AFTER (Fast):**

```php
$pasien = Pasien::withCount('pemeriksaan')->get(); // 1 query saja!
foreach($pasien as $p) {
    echo $p->pemeriksaan_count;
}
```

---

## 🆘 TROUBLESHOOTING

### Problem 1: "Out of Memory"

```
SOLUSI: Edit php.ini
memory_limit = 512M
```

### Problem 2: Command Tidak Ditemukan

```
SOLUSI: Pastikan di folder project
cd C:\laragon\www\MutiaraBunda
```

### Problem 3: Database Error

```
SOLUSI:
1. Cek Laragon MySQL nyala (hijau)
2. Cek .env file DB_DATABASE benar
3. Test: php artisan migrate:status
```

### Problem 4: Terlalu Lambat

```
SOLUSI:
1. Kurangi jumlah data (edit StressTestSeeder.php)
2. Ganti 25000 jadi 5000
3. Ubah batchSize jadi lebih kecil
```

---

## 📚 REFERENCE CEPAT

### Command yang Sering Dipakai:

```bash
# Lihat status
php artisan stress:test status

# Generate data test
php artisan stress:test run

# Test performa
php artisan stress:benchmark all

# Optimasi
php artisan stress:optimize add

# Bersihkan
php artisan stress:test clean

# Help
php artisan list stress
```

---

## ✅ CHECKLIST LENGKAP

Centang setiap langkah yang sudah Anda lakukan:

- [ ]   1. Buka Laragon dan pastikan MySQL nyala
- [ ]   2. Buka Terminal Laragon
- [ ]   3. Jalankan `php artisan stress:test status` (catat hasil)
- [ ]   4. Jalankan `php artisan stress:test run` (tunggu selesai)
- [ ]   5. Jalankan `php artisan stress:test status` lagi (bandingkan)
- [ ]   6. Jalankan `php artisan stress:benchmark all` (catat waktu)
- [ ]   7. Jalankan `php artisan stress:optimize add`
- [ ]   8. Jalankan `php artisan stress:benchmark all` lagi (bandingkan!)
- [ ]   9. Analisa peningkatan performa
- [ ]   10. Jalankan `php artisan stress:test clean` (bersihkan)

**🎉 SELAMAT! Anda sudah menguasai stress testing!**

---

## 💬 TIPS TAMBAHAN

### Untuk Belajar Lebih Lanjut:

1. Baca file [QUICK_START.md](QUICK_START.md) untuk reference cepat
2. Baca file [STRESS_TEST_GUIDE.md](STRESS_TEST_GUIDE.md) untuk detail teknis
3. Install Laravel Debugbar untuk monitoring real-time

### Best Practices:

- ✅ Selalu test dengan data banyak sebelum production
- ✅ Tambahkan index pada kolom yang sering di-WHERE/JOIN
- ✅ Gunakan eager loading untuk relations
- ✅ Monitor slow queries dengan log
- ✅ Lakukan benchmark regular setiap ada fitur baru

---

**🚀 Selamat Mencoba! Jangan ragu untuk explore dan experiment!**

_"Practice makes perfect - testing makes applications fast!"_ ⚡
