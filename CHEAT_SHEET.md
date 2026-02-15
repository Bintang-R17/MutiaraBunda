# 🚀 STRESS TEST CHEAT SHEET

## ⚡ COMMAND CEPAT (Copy-Paste)

### 🎬 Get Started (3 Commands)

```bash
# 1. Generate data test
php artisan stress:test run

# 2. Optimasi database
php artisan stress:optimize add

# 3. Test performa
php artisan stress:benchmark all
```

---

## 📋 ALL COMMANDS

### 🧪 Stress Test Management

```bash
php artisan stress:test run        # Generate 105K data test
php artisan stress:test status     # Lihat status database
php artisan stress:test clean      # Hapus data test
```

### ⚡ Database Optimization

```bash
php artisan stress:optimize add     # Tambah 13 indexes
php artisan stress:optimize check   # Cek indexes ada
php artisan stress:optimize remove  # Hapus indexes
```

### 📊 Performance Benchmark

```bash
php artisan stress:benchmark all         # Semua test
php artisan stress:benchmark queries     # Basic queries saja
php artisan stress:benchmark pagination  # Pagination saja
php artisan stress:benchmark search      # Search saja
php artisan stress:benchmark relations   # Relations saja
```

### 🆘 Help Commands

```bash
php artisan list stress                  # List semua command
php artisan help stress:test             # Help specific command
php artisan --version                    # Check Laravel version
```

---

## 🎯 WORKFLOW STANDARD

### Workflow 1: Quick Test (5 menit)

```bash
php artisan stress:test run          # Generate data
php artisan stress:benchmark all     # Test performa
php artisan stress:test clean        # Clean up
```

### Workflow 2: Full Optimization Test (10 menit)

```bash
php artisan stress:test run              # Generate data
php artisan stress:benchmark all         # Test TANPA index
php artisan stress:optimize add          # Tambah index
php artisan stress:benchmark all         # Test DENGAN index (compare!)
php artisan stress:test clean            # Clean up
```

### Workflow 3: Monitoring Only

```bash
php artisan stress:test status           # Lihat kondisi sekarang
php artisan stress:optimize check        # Cek indexes
```

---

## 📊 INTERPRETASI HASIL

### Waktu Response

| Status           | Waktu     | Action                    |
| ---------------- | --------- | ------------------------- |
| 🟢 **Excellent** | < 50ms    | Mantap!                   |
| 🟡 **Good**      | 50-200ms  | OK, tapi bisa lebih cepat |
| 🟠 **Slow**      | 200-500ms | Butuh optimasi!           |
| 🔴 **Very Slow** | > 500ms   | URGENT! Must optimize!    |

### Query Count (Relations)

| Queries | Status     | Masalah               |
| ------- | ---------- | --------------------- |
| 1-3     | 🟢 Bagus   | No problem            |
| 4-10    | 🟡 OK      | Check eager loading   |
| 11+     | 🔴 Problem | N+1 Query! Use with() |

---

## 🔧 QUICK FIXES

### Fix 1: Query Lambat

```bash
# Solusi: Tambah index
php artisan stress:optimize add
```

### Fix 2: N+1 Query Problem

```php
// ❌ Bad (11 queries)
$pasien = Pasien::get();
foreach($pasien as $p) {
    $p->pemeriksaan; // Query di loop!
}

// ✅ Good (2 queries)
$pasien = Pasien::with('pemeriksaan')->get();
foreach($pasien as $p) {
    $p->pemeriksaan;
}
```

### Fix 3: Pagination Lambat

```php
// ❌ Bad (load semua data)
$pasien = Pasien::all();

// ✅ Good (load per halaman)
$pasien = Pasien::paginate(100);
```

### Fix 4: Search Lambat

```bash
# Solusi: Tambah index pada kolom search
php artisan stress:optimize add

# Atau gunakan Laravel Scout
composer require laravel/scout
```

---

## 💡 TIPS PRO

### 1. Selalu Test Dulu!

```bash
php artisan stress:benchmark queries     # Baseline
# ... make changes ...
php artisan stress:benchmark queries     # Compare
```

### 2. Monitor Real-time

```bash
composer require barryvdh/laravel-debugbar --dev
```

### 3. Cache Results

```php
$count = Cache::remember('pasien_count', 3600, function() {
    return Pasien::count();
});
```

### 4. Limit Columns

```php
// ❌ Select *
Pasien::get();

// ✅ Select specific
Pasien::select('id', 'nama', 'alamat')->get();
```

### 5. Use Chunk for Large Data

```php
Pasien::chunk(1000, function($pasiens) {
    foreach($pasiens as $pasien) {
        // Process
    }
});
```

---

## 🐛 TROUBLESHOOTING

### Error: "Out of Memory"

```bash
# Solution: Increase memory limit
# Edit php.ini:
memory_limit = 512M
```

### Error: "Command not found" atau "php is not recognized"

```bash
# Solution 1: Gunakan Laragon Terminal (RECOMMENDED!)
# Klik kanan icon Laragon → Terminal/Cmder

# Solution 2: Make sure in correct directory
cd C:\laragon\www\MutiaraBunda
php artisan list stress
```

**📖 Baca:** [SETUP_WINDOWS.md](SETUP_WINDOWS.md) untuk panduan lengkap Windows/Laragon

### Error: "Lock wait timeout"

```bash
# Solution: Increase timeout
# Edit my.ini:
innodb_lock_wait_timeout = 300
```

### Error: Database connection

```bash
# Solution: Check .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=

# Test connection
php artisan migrate:status
```

---

## 📈 BENCHMARK TARGETS

### Target Waktu yang Baik

| Operation      | Target  | Max Acceptable |
| -------------- | ------- | -------------- |
| Count          | < 20ms  | < 100ms        |
| Get 100        | < 30ms  | < 150ms        |
| Find by ID     | < 5ms   | < 20ms         |
| Pagination 100 | < 50ms  | < 200ms        |
| Search LIKE    | < 100ms | < 500ms        |
| With Relations | < 100ms | < 300ms        |

### Red Flags 🚩

| Problem      | Indikasi                           | Solusi                        |
| ------------ | ---------------------------------- | ----------------------------- |
| N+1 Query    | 10+ queries untuk simple operation | Use `with()`                  |
| Slow Search  | > 1 second untuk search            | Add index atau use Scout      |
| Slow Count   | > 500ms untuk count                | Add index atau cache          |
| Memory Spike | > 200MB untuk simple query         | Use `chunk()` atau `cursor()` |

---

## 🎓 LEARNING PATH

### Level 1: Beginner

- [x] Generate test data
- [x] Run basic benchmark
- [x] Understand results
- [x] Clean up data

### Level 2: Intermediate

- [ ] Compare before/after optimization
- [ ] Add custom indexes
- [ ] Find N+1 problems
- [ ] Implement caching

### Level 3: Advanced

- [ ] Write custom benchmarks
- [ ] Optimize complex queries
- [ ] Implement Laravel Scout
- [ ] Use Laravel Telescope

---

## 📚 DOCUMENTATION

| File                                                             | Purpose               | When to Use     |
| ---------------------------------------------------------------- | --------------------- | --------------- |
| [TUTORIAL_STRESS_TEST_PEMULA.md](TUTORIAL_STRESS_TEST_PEMULA.md) | Step-by-step tutorial | First time user |
| [WORKSHEET_STRESS_TEST.md](WORKSHEET_STRESS_TEST.md)             | Testing worksheet     | During testing  |
| [QUICK_START.md](QUICK_START.md)                                 | Quick reference       | Quick lookup    |
| [STRESS_TEST_GUIDE.md](STRESS_TEST_GUIDE.md)                     | Complete guide        | Deep dive       |
| **This file**                                                    | Cheat sheet           | Quick commands  |

---

## ⚡ ONE-LINER COMMANDS

```bash
# Full test cycle in one go (copy semua):
php artisan stress:test run && \
php artisan stress:benchmark all && \
php artisan stress:optimize add && \
php artisan stress:benchmark all && \
php artisan stress:test clean

# Status check
php artisan stress:test status && php artisan stress:optimize check

# Clean restart
php artisan stress:test clean && php artisan stress:optimize remove
```

---

## 🎯 QUICK WINS

### Top 5 Optimizations (Highest Impact)

1. **Add Indexes** ⚡ (5-15X faster)

    ```bash
    php artisan stress:optimize add
    ```

2. **Use Eager Loading** ⚡ (5-10X faster)

    ```php
    Model::with('relation')->get()
    ```

3. **Paginate Results** ⚡ (3-5X faster)

    ```php
    Model::paginate(100)
    ```

4. **Cache Counts** ⚡ (100X faster)

    ```php
    Cache::remember('key', 3600, fn() => Model::count())
    ```

5. **Limit Columns** ⚡ (2-3X faster)
    ```php
    Model::select('id', 'name')->get()
    ```

---

## 🔥 EMERGENCY COMMANDS

```bash
# If things go wrong:

# 1. Stop everything and clean
php artisan stress:test clean

# 2. Remove all indexes
php artisan stress:optimize remove

# 3. Check status
php artisan stress:test status

# 4. Fresh start
php artisan migrate:fresh --seed
```

---

## 📞 QUICK REFERENCE

**Website:** http://localhost/mutiara-bunda  
**Database:** Check Laragon → MySQL → HeidiSQL  
**Logs:** storage/logs/laravel.log

**Support Files:**

- Seeder: `database/seeders/StressTestSeeder.php`
- Commands: `app/Console/Commands/Stress*.php`

---

**💡 Remember:** Measure first, optimize second, then measure again!

**🚀 Happy Optimizing!**
