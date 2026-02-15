# Stress Test Seeder Guide

## 📋 Deskripsi

Stress Test Seeder untuk testing performa aplikasi dengan data dalam jumlah besar.

## 📊 Data yang Dibuat

- **25,000** Data Pasien
- **50,000** Data Pemeriksaan (rata-rata 2 pemeriksaan per pasien)
- **30,000** Data Kunjungan (Visits)

**Total: 105,000 records**

## 🚀 Cara Menjalankan

### 1. Jalankan Stress Test Seeder

```bash
php artisan db:seed --class=StressTestSeeder
```

### 2. Reset Database dan Jalankan Semua Seeder

```bash
php artisan migrate:fresh --seed
php artisan db:seed --class=StressTestSeeder
```

### 3. Hanya Reset Stress Test Data

```bash
# Hapus data test
php artisan tinker
>>> DB::table('visits')->truncate();
>>> DB::table('tambah_data')->truncate();
>>> DB::table('pasien')->where('created_at', '>', now()->subHour())->delete();
```

## ⏱️ Estimasi Waktu

- Pasien (25,000): ~15-30 detik
- Pemeriksaan (50,000): ~30-60 detik
- Visits (30,000): ~20-40 detik

**Total waktu: 1-2 menit** (tergantung spesifikasi server)

## 🔍 Testing Performa

### 1. Monitor Waktu Query

```php
// Tambahkan di AppServiceProvider.php boot()
DB::listen(function($query) {
    if ($query->time > 1000) { // Query lebih dari 1 detik
        Log::warning('Slow Query', [
            'sql' => $query->sql,
            'time' => $query->time,
            'bindings' => $query->bindings
        ]);
    }
});
```

### 2. Test Pagination

```php
// Test performance pagination
$pasien = Pasien::paginate(100); // Coba dengan berbagai jumlah
```

### 3. Test Search

```php
// Test search performance
$results = Pasien::where('nama', 'like', '%John%')->get();
```

### 4. Test Join & Relations

```php
// Test eager loading
$pasien = Pasien::with('pemeriksaan')->limit(100)->get();

// Test query dengan join
$results = Pasien::join('tambah_data', 'pasien.id', '=', 'tambah_data.id_pasien')
                 ->select('pasien.*')
                 ->get();
```

## 💡 Tips Optimasi

### 1. Tambahkan Index

```sql
-- Index untuk field yang sering dicari
ALTER TABLE pasien ADD INDEX idx_nama (nama);
ALTER TABLE pasien ADD INDEX idx_tanggal_lahir (tanggal_lahir);
ALTER TABLE tambah_data ADD INDEX idx_tanggal_periksa (tanggal_periksa);
ALTER TABLE tambah_data ADD INDEX idx_id_pasien (id_pasien);
ALTER TABLE visits ADD INDEX idx_patient_id (patient_id);
ALTER TABLE visits ADD INDEX idx_waktu_datang (waktu_datang);
```

### 2. Optimize Queries

```php
// Gunakan select() untuk limit kolom
Pasien::select('id', 'nama', 'alamat')->get();

// Gunakan chunk() untuk data besar
Pasien::chunk(1000, function($pasiens) {
    // Process each chunk
});

// Gunakan cursor() untuk memory efficiency
foreach (Pasien::cursor() as $pasien) {
    // Process one by one without loading all to memory
}
```

### 3. Cache Results

```php
// Cache hasil query yang sering diakses
$count = Cache::remember('pasien_count', 3600, function() {
    return Pasien::count();
});
```

## 🧪 Benchmark Testing

### 1. Test Waktu Loading Page

```bash
# Install Laravel Debugbar
composer require barryvdh/laravel-debugbar --dev
```

### 2. Test dengan Apache Benchmark

```bash
# Test 1000 requests dengan 10 concurrent
ab -n 1000 -c 10 http://localhost/mutiara-bunda/pasien
```

### 3. Monitor Database

```sql
-- Check slow queries
SHOW FULL PROCESSLIST;

-- Check table size
SELECT
    table_name AS 'Table',
    ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'Size (MB)'
FROM information_schema.TABLES
WHERE table_schema = 'your_database_name'
ORDER BY (data_length + index_length) DESC;
```

## 🗑️ Clean Up Setelah Testing

```bash
# Hapus semua data test
php artisan migrate:fresh

# Atau restore ke seeder normal
php artisan migrate:fresh --seed
```

## ⚠️ Warning

- **Jangan jalankan di production!**
- Pastikan backup database sebelum testing
- Monitor disk space (data ini akan memakan ~500MB-1GB)
- Sesuaikan jumlah data dalam seeder jika perlu

## 🐛 Debugging Performa

Jika menemukan masalah performa:

1. **Check N+1 Query Problem**
    - Gunakan `debugbar` atau `telescope`
    - Lihat jumlah query yang dijalankan

2. **Check Missing Index**
    - Lihat EXPLAIN query yang lambat
    - Tambahkan index pada kolom yang di-WHERE/JOIN

3. **Check Memory Usage**
    - Monitor dengan `memory_get_usage()`
    - Gunakan `chunk()` atau `cursor()` untuk data besar

4. **Check Server Resources**
    - CPU usage
    - RAM usage
    - Disk I/O

## 📝 Catatan

- Seeder menggunakan batch insert (1000 records per batch) untuk efisiensi
- Progress bar ditampilkan untuk monitoring
- Foreign key checks di-disable sementara untuk speed
- Data menggunakan Faker Indonesia locale
