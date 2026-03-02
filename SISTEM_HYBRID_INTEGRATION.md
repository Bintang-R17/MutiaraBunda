# 🏥 Dokumentasi Sistem Hybrid - Integrasi Lengkap

## 📊 Arsitektur Database

Sistem ini menggunakan **pendekatan hybrid** yang menggabungkan fleksibilitas dan struktur data yang terorganisir.

---

## 🔗 Struktur Tabel

### **1. Master Table: `visits`**

**Fungsi:** Tabel utama untuk mencatat SETIAP kunjungan pasien

| Field           | Type     | Keterangan                            |
| --------------- | -------- | ------------------------------------- |
| id              | BIGINT   | Primary key                           |
| patient_id      | BIGINT   | FK ke `pasien`                        |
| bidan_id        | BIGINT   | FK ke `users` (staff yang handle)     |
| jenis_kunjungan | ENUM     | 'hamil', 'anak', 'umum', 'imunisasi'  |
| waktu_datang    | DATETIME | Waktu check-in                        |
| waktu_selesai   | DATETIME | Waktu selesai pelayanan               |
| catatan_singkat | TEXT     | Catatan cepat                         |
| status          | ENUM     | 'waiting', 'in_progress', 'completed' |

**Relasi:**

```
visits (1) ──→ (0..1) pregnancy_records
       (1) ──→ (0..1) child_records
       (1) ──→ (0..1) immunization_records
       (1) ──→ (0..1) general_records
       (1) ──→ (0..1) tambah_data (pemeriksaan medis)
```

---

### **2. Tabel Spesifik Jenis Kunjungan**

#### **A. `pregnancy_records` (Kunjungan Bumil)**

Data khusus ibu hamil:

- Usia kehamilan (minggu)
- Tekanan darah
- Berat badan
- Tinggi fundus
- Keluhan & tindakan

#### **B. `child_records` (Kunjungan Anak)**

Data pertumbuhan anak:

- Berat badan
- Tinggi badan
- Suhu tubuh
- Keluhan & edukasi

#### **C. `immunization_records` (Imunisasi)**

Data vaksinasi:

- Jenis imunisasi (BCG, Polio, DPT, dll)
- Dosis ke-
- Lokasi suntik
- Catatan reaksi

#### **D. `general_records` (Kunjungan Umum)**

Untuk konsultasi ringan:

- Keluhan
- Pemeriksaan singkat
- Tindakan & saran

---

### **3. Tabel `tambah_data` (Rekam Medis Lengkap)**

**Fungsi:** Untuk pemeriksaan medis lengkap dengan diagnosa dan resep obat

| Field           | Type          | Keterangan                      |
| --------------- | ------------- | ------------------------------- |
| id              | BIGINT        | Primary key (auto-increment)    |
| visit_id        | BIGINT        | **FK ke `visits` (NULLABLE)**   |
| id_pemeriksaan  | VARCHAR(20)   | Nomor rekam medis (PMR001, dst) |
| id_pasien       | BIGINT        | FK ke `pasien`                  |
| jenis_kunjungan | VARCHAR(50)   | Jenis pemeriksaan               |
| tanggal_periksa | DATETIME      | Waktu pemeriksaan               |
| tensi           | VARCHAR(20)   | Tekanan darah                   |
| suhu            | DECIMAL(4,1)  | Suhu tubuh                      |
| umur            | INT           | Umur saat periksa               |
| tinggi_badan    | FLOAT         | TB (cm)                         |
| berat_badan     | FLOAT         | BB (kg)                         |
| nama_pemeriksa  | VARCHAR(100)  | Dokter/bidan                    |
| diagnosa        | TEXT          | Diagnosa medis                  |
| tindakan        | TEXT          | Tindakan yang dilakukan         |
| total_harga     | DECIMAL(10,2) | Total biaya                     |
| status          | ENUM          | 'pending', 'completed'          |

**Relasi:**

- **BelongsTo `visits`** (jika ada visit parent)
- **BelongsTo `pasien`**
- **HasMany `obat_pemeriksaan`** (resep obat)

---

### **4. Tabel `obat_pemeriksaan`**

**Fungsi:** Detail resep obat dari pemeriksaan medis

| Field          | Type          | Keterangan          |
| -------------- | ------------- | ------------------- |
| id             | BIGINT        | Primary key         |
| tambah_data_id | BIGINT        | FK ke `tambah_data` |
| id_obat        | BIGINT        | FK ke `obat`        |
| jumlah         | INT           | Jumlah obat         |
| subtotal       | DECIMAL(10,2) | Harga × jumlah      |

---

## 🔄 Alur Kerja (Workflow)

### **Skenario 1: Kunjungan Bumil (Hamil)**

```
1. Pasien check-in
   └─ Buat record di `visits`
      - jenis_kunjungan = 'hamil'
      - status = 'waiting'

2. Bidan periksa
   └─ Isi form khusus bumil → `pregnancy_records`
      - Usia kehamilan
      - Tekanan darah
      - Berat badan
      - Tinggi fundus
   └─ Update visit.status = 'in_progress'

3. [OPTIONAL] Jika ada keluhan medis serius:
   └─ Buat record di `tambah_data`
      - visit_id = visit.id
      - Diagnosa lengkap
      - Tindakan
   └─ [OPTIONAL] Jika perlu obat:
      └─ Tambah record di `obat_pemeriksaan`

4. Selesai
   └─ Update visit.status = 'completed'
   └─ Set visit.waktu_selesai
```

---

### **Skenario 2: Kunjungan Anak**

```
1. Pasien check-in
   └─ Buat record di `visits` (jenis: 'anak')

2. Bidan periksa pertumbuhan
   └─ Isi form → `child_records`
      - Berat badan, Tinggi badan
      - Suhu tubuh
      - Tindakan edukasi

3. [OPTIONAL] Jika anak sakit:
   └─ Buat `tambah_data` dengan diagnosa + resep obat

4. Selesai
```

---

### **Skenario 3: Imunisasi**

```
1. Pasien check-in
   └─ Buat record di `visits` (jenis: 'imunisasi')

2. Bidan lakukan vaksinasi
   └─ Isi form → `immunization_records`
      - Jenis vaksin (BCG, Polio, dll)
      - Dosis ke-
      - Lokasi suntik

3. [OPTIONAL] Jika ada reaksi atau komplikasi:
   └─ Buat `tambah_data` untuk catatan medis

4. Selesai
```

---

### **Skenario 4: Kunjungan Umum (Pemeriksaan Medis)**

```
1. Pasien check-in
   └─ Buat record di `visits` (jenis: 'umum')

2. Pilihan:

   A. Konsultasi Ringan:
      └─ Isi `general_records` (keluhan singkat + saran)

   B. Pemeriksaan Lengkap:
      └─ Buat `tambah_data`
         - Tensi, suhu, TB, BB
         - Diagnosa
         - Tindakan
      └─ Tambah resep obat di `obat_pemeriksaan`

3. Selesai
```

---

## 📝 Contoh Penggunaan di Code

### **1. Membuat Kunjungan Baru**

```php
// Step 1: Buat visit master
$visit = Visit::create([
    'patient_id' => $pasien->id,
    'bidan_id' => auth()->id(),
    'jenis_kunjungan' => 'hamil',
    'waktu_datang' => now(),
    'status' => 'waiting',
]);

// Step 2: Isi data spesifik bumil
$pregnancyRecord = PregnancyRecord::create([
    'visit_id' => $visit->id,
    'usia_kehamilan' => 28,
    'tekanan_darah' => '120/80',
    'berat_badan' => 65,
    'tinggi_fundus' => 28,
    'keluhan_utama' => 'Mual ringan',
    'tindakan_saran' => 'Istirahat cukup, minum vitamin',
]);

// Step 3 [OPTIONAL]: Jika perlu pemeriksaan medis lengkap
$pemeriksaan = Pemeriksaan::create([
    'visit_id' => $visit->id,
    'id_pemeriksaan' => 'PMR' . str_pad($nextId, 6, '0', STR_PAD_LEFT),
    'id_pasien' => $pasien->id,
    'jenis_kunjungan' => 'Konsultasi Umum',
    'tanggal_periksa' => now(),
    'tensi' => '120/80',
    'suhu' => 36.5,
    // ... field lainnya
    'diagnosa' => 'Hiperemesis gravidarum ringan',
    'tindakan' => 'Pemberian vitamin B6',
    'status' => 'completed',
]);

// Step 4 [OPTIONAL]: Tambah resep obat
ObatPemeriksaan::create([
    'tambah_data_id' => $pemeriksaan->id,
    'id_obat' => 3, // Vitamin
    'jumlah' => 30,
    'subtotal' => 90000,
]);

// Step 5: Selesai
$visit->update([
    'status' => 'completed',
    'waktu_selesai' => now(),
]);
```

---

### **2. Mengambil History Lengkap Pasien**

```php
// Ambil semua kunjungan pasien
$pasien = Pasien::with([
    'visits' => function($query) {
        $query->with([
            'pregnancyRecord',
            'childRecord',
            'immunizationRecord',
            'generalRecord',
            'pemeriksaan.obatPemeriksaan.obat',
        ])->orderBy('waktu_datang', 'desc');
    }
])->find($id);

// Loop kunjungan
foreach ($pasien->visits as $visit) {
    echo "Kunjungan: {$visit->waktu_datang}\n";
    echo "Jenis: {$visit->jenis_kunjungan}\n";

    // Tampilkan data spesifik
    switch ($visit->jenis_kunjungan) {
        case 'hamil':
            if ($visit->pregnancyRecord) {
                echo "Usia Kehamilan: {$visit->pregnancyRecord->usia_kehamilan} minggu\n";
            }
            break;
        case 'anak':
            if ($visit->childRecord) {
                echo "BB: {$visit->childRecord->berat_badan} kg\n";
                echo "TB: {$visit->childRecord->tinggi_badan} cm\n";
            }
            break;
        // dst...
    }

    // Jika ada pemeriksaan medis
    if ($visit->pemeriksaan) {
        echo "Diagnosa: {$visit->pemeriksaan->diagnosa}\n";
        echo "Obat:\n";
        foreach ($visit->pemeriksaan->obatPemeriksaan as $obat) {
            echo "- {$obat->obat->nama_obat} ({$obat->jumlah})\n";
        }
    }
}
```

---

### **3. Query Statistics**

```php
// Total kunjungan hari ini
$todayVisits = Visit::whereDate('waktu_datang', today())->count();

// Kunjungan per jenis
$byJenis = Visit::selectRaw('jenis_kunjungan, COUNT(*) as total')
    ->groupBy('jenis_kunjungan')
    ->get();

// Kunjungan dengan pemeriksaan medis
$withMedicalExam = Visit::has('pemeriksaan')->count();

// Pasien bumil aktif (kunjungan terakhir < 30 hari)
$activeBumil = Visit::where('jenis_kunjungan', 'hamil')
    ->where('waktu_datang', '>=', now()->subDays(30))
    ->distinct('patient_id')
    ->count();
```

---

## ✅ Keuntungan Sistem Hybrid

1. **Fleksibel:** Support berbagai jenis kunjungan dengan data spesifik masing-masing
2. **Terstruktur:** Data terpisah rapi per jenis, mudah query
3. **Backward Compatible:** Data lama di `tambah_data` masih bisa dipakai
4. **Scalable:** Mudah tambah jenis kunjungan baru (tinggal buat tabel baru + relasi ke visits)
5. **Complete History:** Semua kunjungan tercatat di satu tempat (`visits`)
6. **Optional Medical Exam:** Tidak semua kunjungan butuh pemeriksaan medis lengkap

---

## 🚀 Cara Deploy

```bash
# 1. Jalankan migration
php artisan migrate:fresh --seed

# 2. Cek hasil
php artisan tinker
>>> Visit::count();  // Harus ada data
>>> Pemeriksaan::whereNotNull('visit_id')->count();  // Semua linked
```

---

## 📋 Checklist Implementasi

- [x] Migration `add_visit_id_to_tambah_data`
- [x] Migration `add_jenis_kunjungan_to_tambah_data`
- [x] Model `Pemeriksaan` updated (relasi ke Visit)
- [x] Model `Visit` updated (relasi ke Pemeriksaan)
- [x] Seeder `VisitSeeder` created
- [x] Seeder `PemeriksaanSeeder` updated (jenis_kunjungan)
- [x] `DatabaseSeeder` updated (urutan seeder)
- [ ] Controller untuk handle form kunjungan
- [ ] View untuk form per jenis kunjungan
- [ ] View untuk history kunjungan

---

**Last Updated:** 17 Februari 2026
