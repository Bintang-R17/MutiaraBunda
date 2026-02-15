# 🚀 Quick Start - Stress Test Guide

## ⚡ Perintah Cepat

### 1. Jalankan Stress Test (25,000 data)

```bash
php artisan stress:test run
```

### 2. Lihat Status Database

```bash
php artisan stress:test status
```

### 3. Tambahkan Index untuk Optimasi

```bash
php artisan stress:optimize add
```

### 4. Jalankan Benchmark Test

```bash
php artisan stress:benchmark all
```

### 5. Bersihkan Data Test

```bash
php artisan stress:test clean
```

---

## 📋 Command Reference

### Stress Test Commands

| Command                          | Deskripsi                                   |
| -------------------------------- | ------------------------------------------- |
| `php artisan stress:test run`    | Jalankan stress test (buat 105,000 records) |
| `php artisan stress:test clean`  | Hapus semua data test                       |
| `php artisan stress:test status` | Lihat status database saat ini              |

### Optimize Commands

| Command                              | Deskripsi                        |
| ------------------------------------ | -------------------------------- |
| `php artisan stress:optimize add`    | Tambahkan indexes untuk performa |
| `php artisan stress:optimize remove` | Hapus indexes optimasi           |
| `php artisan stress:optimize check`  | Cek indexes yang ada             |

### Benchmark Commands

| Command                                   | Deskripsi                      |
| ----------------------------------------- | ------------------------------ |
| `php artisan stress:benchmark all`        | Jalankan semua benchmark tests |
| `php artisan stress:benchmark queries`    | Test basic queries             |
| `php artisan stress:benchmark pagination` | Test pagination                |
| `php artisan stress:benchmark search`     | Test search operations         |
| `php artisan stress:benchmark relations`  | Test relations & joins         |

---

## 🎯 Workflow Testing

### Skenario 1: Testing Performa Dasar

```bash
# 1. Buat data test
php artisan stress:test run

# 2. Lihat status
php artisan stress:test status

# 3. Test performa tanpa index
php artisan stress:benchmark all

# 4. Tambahkan index
php artisan stress:optimize add

# 5. Test lagi dengan index
php artisan stress:benchmark all

# 6. Bandingkan hasilnya!
```

### Skenario 2: Find Bottleneck

```bash
# 1. Jalankan test
php artisan stress:test run

# 2. Test queries
php artisan stress:benchmark queries
# ❌ Jika lambat → Tambah index

# 3. Test pagination
php artisan stress:benchmark pagination
# ❌ Jika lambat → Kurangi page size

# 4. Test search
php artisan stress:benchmark search
# ❌ Jika lambat → Tambah index atau gunakan scout

# 5. Test relations
php artisan stress:benchmark relations
# ❌ Jika lambat → Gunakan eager loading
```

### Skenario 3: Before Production

```bash
# 1. Test dengan data production-like
php artisan stress:test run

# 2. Optimize
php artisan stress:optimize add

# 3. Benchmark
php artisan stress:benchmark all

# 4. Monitor hasil, jika OK → cleanup
php artisan stress:test clean
```

---

## 📊 Interpretasi Hasil

### Waktu Response yang Baik

| Operation        | Good    | OK        | Slow       | Very Slow |
| ---------------- | ------- | --------- | ---------- | --------- |
| Simple Query     | < 10ms  | 10-50ms   | 50-200ms   | > 200ms   |
| Pagination (100) | < 20ms  | 20-100ms  | 100-300ms  | > 300ms   |
| Search           | < 50ms  | 50-200ms  | 200-500ms  | > 500ms   |
| With Relations   | < 100ms | 100-300ms | 300-1000ms | > 1000ms  |

### Tindakan Jika Lambat

**🐌 Query Lambat:**

- ✅ Tambah index: `php artisan stress:optimize add`
- ✅ Gunakan select() untuk batasi kolom
- ✅ Gunakan chunk() untuk data besar

**🐌 Pagination Lambat:**

- ✅ Kurangi items per page
- ✅ Gunakan cursor pagination untuk dataset besar
- ✅ Cache hasil pagination

**🐌 Search Lambat:**

- ✅ Tambah index pada kolom yang di-search
- ✅ Gunakan Laravel Scout untuk full-text search
- ✅ Implementasi Elasticsearch untuk search kompleks

**🐌 Relations Lambat (N+1 Problem):**

- ✅ Gunakan eager loading: `with()`
- ✅ Gunakan lazy eager loading: `load()`
- ✅ Cache relations jika data jarang berubah

---

## 🔧 Troubleshooting

### Problem: "Out of Memory"

```bash
# Solusi: Tingkatkan memory_limit di php.ini
memory_limit = 512M

# Atau gunakan chunk dalam seeder
# Edit StressTestSeeder.php, kurangi $batchSize
```

### Problem: "Lock wait timeout exceeded"

```bash
# Solusi: Tingkatkan timeout
SET innodb_lock_wait_timeout = 300;

# Atau jalankan dengan batch lebih kecil
```

### Problem: "Query too slow"

```bash
# 1. Check indexes
php artisan stress:optimize check

# 2. Add missing indexes
php artisan stress:optimize add

# 3. Analyze slow query
EXPLAIN SELECT * FROM pasien WHERE nama LIKE '%test%';
```

### Problem: "Disk space full"

```bash
# Check size
php artisan stress:test status

# Clean if needed
php artisan stress:test clean
```

---

## 💡 Tips & Best Practices

### 1. Testing di Development

```bash
# Gunakan .env.testing
DB_CONNECTION=mysql
DB_DATABASE=mutiara_bunda_test
```

### 2. Monitoring Real-time

```bash
# Install Laravel Debugbar
composer require barryvdh/laravel-debugbar --dev

# Atau Laravel Telescope
composer require laravel/telescope --dev
php artisan telescope:install
```

### 3. Caching Strategy

```php
// Cache count hasil
$count = Cache::remember('pasien_count', 3600, fn() => Pasien::count());

// Cache search results
$results = Cache::remember('search_' . $term, 600, fn() =>
    Pasien::where('nama', 'like', "%{$term}%")->get()
);
```

### 4. Query Optimization

```php
// ❌ Bad
$pasien = Pasien::all();
foreach($pasien as $p) {
    echo $p->pemeriksaan->count();
}

// ✅ Good
$pasien = Pasien::withCount('pemeriksaan')->get();
foreach($pasien as $p) {
    echo $p->pemeriksaan_count;
}
```

---

## 📝 Checklist Testing

- [ ] Run stress test: `php artisan stress:test run`
- [ ] Check status: `php artisan stress:test status`
- [ ] Benchmark tanpa index: `php artisan stress:benchmark all`
- [ ] Add indexes: `php artisan stress:optimize add`
- [ ] Benchmark dengan index: `php artisan stress:benchmark all`
- [ ] Compare results (note improvement %)
- [ ] Test pagination di browser
- [ ] Test search di browser
- [ ] Monitor query log
- [ ] Check untuk N+1 problems
- [ ] Cleanup: `php artisan stress:test clean`

---

## 🆘 Butuh Bantuan?

Lihat file lengkap: [STRESS_TEST_GUIDE.md](STRESS_TEST_GUIDE.md)

Command list: `php artisan list stress`
