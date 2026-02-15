# ✅ STRESS TEST SYSTEM - IMPLEMENTASI LENGKAP

## 📦 Yang Sudah Dibuat

### 1. **StressTestSeeder.php**

Seeder untuk generate 105,000 data test:

- 📝 25,000 Pasien
- 📝 50,000 Pemeriksaan
- 📝 30,000 Visits (Kunjungan)

**Fitur:**

- ✅ Batch insert (1000 records/batch) untuk efisiensi
- ✅ Progress bar untuk monitoring
- ✅ Data realistic menggunakan Faker Indonesia
- ✅ Foreign key management otomatis
- ✅ Capture waktu eksekusi

### 2. **StressTestCommand.php**

Command untuk mengelola stress test:

```bash
php artisan stress:test run      # Jalankan stress test
php artisan stress:test clean    # Hapus data test
php artisan stress:test status   # Lihat status database
```

**Fitur:**

- ✅ Confirmation prompt untuk safety
- ✅ Real-time monitoring (waktu & memory)
- ✅ Status dashboard dengan table view
- ✅ Recommendations otomatis
- ✅ Database size calculator

### 3. **StressOptimizeCommand.php**

Command untuk database optimization:

```bash
php artisan stress:optimize add     # Tambah indexes
php artisan stress:optimize remove  # Hapus indexes
php artisan stress:optimize check   # Cek indexes
```

**Indexes yang Ditambahkan:**

- pasien: nama, tanggal_lahir, jenis_kelamin, created_at
- tambah_data: id_pasien, tanggal_periksa, status, diagnosa
- visits: patient_id, bidan_id, waktu_datang, status, jenis_kunjungan

### 4. **StressBenchmarkCommand.php**

Command untuk mengukur performa:

```bash
php artisan stress:benchmark all         # Semua tests
php artisan stress:benchmark queries     # Test queries
php artisan stress:benchmark pagination  # Test pagination
php artisan stress:benchmark search      # Test search
php artisan stress:benchmark relations   # Test relations
```

**Tests yang Dijalankan:**

- ✅ Basic queries (count, get, find, where)
- ✅ Pagination (10, 50, 100, 500, 1000 per page)
- ✅ Search operations (LIKE, multiple WHERE, date range)
- ✅ Relations & joins (eager loading vs N+1, withCount)

### 5. **Dokumentasi**

- **STRESS_TEST_GUIDE.md** - Guide lengkap & detail
- **QUICK_START.md** - Quick reference untuk testing cepat

---

## 🚀 QUICK START (3 Langkah)

### Langkah 1: Generate Data Test

```bash
php artisan stress:test run
```

Output:

```
🚀 Memulai Stress Test Seeder - 25,000 data...
📝 Membuat 25,000 data pasien...
 25/25 [▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓▓] 100%
✅ Selesai membuat pasien dalam 12.45 detik
...
```

### Langkah 2: Optimize Database

```bash
php artisan stress:optimize add
```

Output:

```
🔧 Menambahkan indexes untuk optimasi...
✅ Added: pasien.idx_nama
✅ Added: pasien.idx_tanggal_lahir
...
✅ Selesai! 13 indexes ditambahkan
```

### Langkah 3: Run Benchmark

```bash
php artisan stress:benchmark all
```

Output:

```
🏃 Memulai Benchmark Testing...
📊 Testing dengan 25000 pasien

🔍 Test 1: Basic Queries
+-------------------------+---------+----------+
| Query                   | Records | Time     |
+-------------------------+---------+----------+
| Count All Pasien        | 25000   | 45.32ms  |
| Get 100 Pasien          | 100     | 12.15ms  |
...
```

---

## 📊 Cara Menggunakan untuk Find Bottleneck

### Scenario: Menemukan Query Lambat

```bash
# 1. Generate data
php artisan stress:test run

# 2. Test performa TANPA index
php artisan stress:benchmark queries
# Catat waktu: misalnya "Search: 500ms"

# 3. Tambahkan index
php artisan stress:optimize add

# 4. Test lagi DENGAN index
php artisan stress:benchmark queries
# Bandingkan: misalnya "Search: 45ms"
# → Peningkatan 91%! 🎉
```

### Scenario: Menemukan N+1 Query Problem

```bash
# Run relation benchmark
php artisan stress:benchmark relations

# Output example:
# Without Eager Loading: 11 queries, 150ms
# With Eager Loading: 2 queries, 25ms
# → 83% lebih cepat dengan eager loading!
```

### Scenario: Test Pagination Performa

```bash
# Test berbagai page size
php artisan stress:benchmark pagination

# Hasil:
# 10 per page: 15ms  ✅ Cepat
# 100 per page: 45ms ✅ OK
# 1000 per page: 250ms ⚠️ Slow
# → Gunakan max 100 items per page
```

---

## 🎯 Contoh Output Lengkap

### Status Database

```bash
$ php artisan stress:test status

📊 Status Database:

+-----------------+------------------+
| Tabel           | Jumlah Records   |
+-----------------+------------------+
| Pasien          | 25,000           |
| Pemeriksaan     | 50,000           |
| Visits          | 30,000           |
| Users           | 15               |
| ---             | ---              |
| Total Records   | 105,015          |
| Database Size   | 487.5 MB         |
+-----------------+------------------+

⚠️  Rekomendasi: Gunakan pagination dan indexing untuk performa optimal
💡 Tips Optimasi:
   1. Tambahkan index: php artisan stress:optimize
   2. Gunakan eager loading untuk relations
   3. Cache hasil query yang sering diakses
   4. Gunakan chunk() untuk data besar
```

### Benchmark All

```bash
$ php artisan stress:benchmark all

🏃 Memulai Benchmark Testing...
📊 Testing dengan 25000 pasien

🔍 Test 1: Basic Queries
+---------------------------+---------+----------+
| Query                     | Records | Time     |
+---------------------------+---------+----------+
| Count All Pasien          | 25000   | 45.32ms  |
| Get 100 Pasien            | 100     | 12.15ms  |
| Get 100 (Select Limited)  | 100     | 8.45ms   |
| Find by ID                | 1       | 2.10ms   |
| Where (Gender=L) 100      | 100     | 15.67ms  |
+---------------------------+---------+----------+

📄 Test 2: Pagination
+-------------+-------+---------+
| Page Size   | Total | Time    |
+-------------+-------+---------+
| 10 per page | 25000 | 15.23ms |
| 50 per page | 25000 | 28.45ms |
| 100 per page| 25000 | 45.12ms |
| 500 per page| 25000 | 178.90ms|
| 1000 per page|25000 | 320.45ms|
+-------------+-------+---------+

🔎 Test 3: Search Operations
+-------------------+-------+---------+
| Search Type       | Found | Time    |
+-------------------+-------+---------+
| LIKE Search (nama)| 87    | 125.45ms|
| Multiple WHERE    | 45    | 95.23ms |
| Date Range        | 100   | 67.89ms |
+-------------------+-------+---------+

🔗 Test 4: Relations & Joins
+---------------------------+----------------+---------+
| Relation Test             | Queries/Records| Time    |
+---------------------------+----------------+---------+
| Without Eager Loading (10)| 11            | 156.78ms|
| With Eager Loading (10)   | 2             | 25.34ms |
| Join Query (100)          | 100           | 45.67ms |
| Count Relations (100)     | 100           | 78.90ms |
+---------------------------+----------------+---------+

💡 Eager loading 83.84% lebih cepat!
```

---

## 🔍 Cara Membaca Hasil Benchmark

### Color Coding

- 🟢 **Hijau** (< 100ms): Performa excellent
- 🟡 **Kuning** (100-500ms): Performa OK, tapi bisa dioptimasi
- 🔴 **Merah** (> 500ms): SLOW! Butuh optimasi

### Interpretasi

```
LIKE Search (nama): 125.45ms (Kuning)
→ Artinya: Search agak lambat
→ Solusi: Tambah index pada kolom 'nama'
→ Command: php artisan stress:optimize add

Without Eager Loading: 156.78ms (11 queries)
With Eager Loading: 25.34ms (2 queries)
→ Artinya: N+1 problem terjadi
→ Solusi: Selalu gunakan ->with() untuk load relations
```

---

## 💾 Clean Up Setelah Testing

```bash
# Hapus semua data test
php artisan stress:test clean

# Atau reset complete
php artisan migrate:fresh --seed
```

---

## 📚 File Reference

| File                  | Path                                              | Purpose                 |
| --------------------- | ------------------------------------------------- | ----------------------- |
| **Seeder**            | `database/seeders/StressTestSeeder.php`           | Generate 105K data      |
| **Test Command**      | `app/Console/Commands/StressTestCommand.php`      | Manage testing          |
| **Optimize Command**  | `app/Console/Commands/StressOptimizeCommand.php`  | Database optimization   |
| **Benchmark Command** | `app/Console/Commands/StressBenchmarkCommand.php` | Performance measurement |
| **Guide**             | `STRESS_TEST_GUIDE.md`                            | Complete guide          |
| **Quick Start**       | `QUICK_START.md`                                  | Quick reference         |

---

## ⚡ Command Cheatsheet

```bash
# === TESTING ===
php artisan stress:test run          # Buat 105K data test
php artisan stress:test status       # Lihat status database
php artisan stress:test clean        # Hapus data test

# === OPTIMIZATION ===
php artisan stress:optimize add      # Tambah indexes
php artisan stress:optimize check    # Cek indexes
php artisan stress:optimize remove   # Hapus indexes

# === BENCHMARK ===
php artisan stress:benchmark all         # Full benchmark
php artisan stress:benchmark queries     # Test queries saja
php artisan stress:benchmark pagination  # Test pagination saja
php artisan stress:benchmark search      # Test search saja
php artisan stress:benchmark relations   # Test relations saja

# === ARTISAN HELP ===
php artisan list stress              # List semua command
php artisan help stress:test         # Help untuk command tertentu
```

---

## ⚠️ Important Notes

1. **Jangan di Production!** - Stress test hanya untuk development/staging
2. **Backup Database** - Selalu backup sebelum testing
3. **Monitor Resources** - Pastikan ada cukup disk space (~1GB)
4. **Check .env** - Pastikan DB_DATABASE benar
5. **Indexes** - Jangan lupa add indexes setelah test

---

## 🎉 Selesai!

Anda sekarang punya complete stress testing system untuk:

- ✅ Generate ribuan data realistic
- ✅ Measure performa queries
- ✅ Find bottlenecks
- ✅ Optimize database dengan indexes
- ✅ Compare before/after optimization

**Happy Testing! 🚀**

---

## 💬 Tips Tambahan

### Monitor Real-time

```bash
# Install Laravel Debugbar (recommended)
composer require barryvdh/laravel-debugbar --dev
```

### Enable Query Log

```php
// Tambah di AppServiceProvider boot()
if (config('app.debug')) {
    DB::listen(function($query) {
        Log::debug('Query', [
            'sql' => $query->sql,
            'time' => $query->time . 'ms'
        ]);
    });
}
```

### Cache Strategy

```php
// Cache count
$count = Cache::remember('key', 3600, fn() => Model::count());

// Cache query results
$data = Cache::remember('key', 600, fn() => Model::all());
```

---

**💡 Pro Tip:** Jalankan benchmark SEBELUM dan SESUDAH optimization untuk melihat improvement percentage!
