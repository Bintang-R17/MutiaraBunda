# Sistem Informasi Klinik Mutiara Bunda

Sistem Informasi Klinik Mutiara Bunda adalah platform berbasis web yang dikembangkan menggunakan framework Laravel 10. Sistem ini dirancang untuk mengelola alur operasional klinik secara menyeluruh, mulai dari halaman depan publik (landing page), pencatatan rekam medis dan kunjungan oleh resepsionis/bidan, hingga analisis data bisnis tingkat lanjut untuk manajemen.

---

## Arsitektur Data Hybrid

Sistem ini menggunakan **pendekatan database hybrid** untuk menggabungkan fleksibilitas pencatatan kunjungan medis tanpa merusak riwayat pemeriksaan lama (legacy data). Inti dari arsitektur ini adalah tabel master `visits` yang menghubungkan pasien ke rekam medis spesifik.

### Visualisasi Relasi Database (ERD)

```mermaid
erDiagram
    pasien ||--o{ visits : "memiliki"
    users ||--o{ visits : "dilayani oleh"
    visits ||--o| pregnancy_records : "kunjungan hamil (ANC)"
    visits ||--o| child_records : "kunjungan anak"
    visits ||--o| immunization_records : "kunjungan imunisasi"
    visits ||--o| general_records : "kunjungan umum"
    visits ||--o| tambah_data : "kunjungan tindakan medis & resep (legacy & new)"
    tambah_data ||--o{ obat_pemeriksaan : "memiliki resep"
    obat_pemeriksaan }|--|| obat : "menggunakan"
```

### Struktur Tabel Utama

1. **Master Table: `visits`**: Tabel utama untuk mencatat setiap kunjungan pasien.
    - `id` (BIGINT, Primary Key)
    - `patient_id` (BIGINT, FK ke `pasien`)
    - `bidan_id` (BIGINT, FK ke `users`)
    - `jenis_kunjungan` (ENUM: 'hamil', 'anak', 'umum', 'imunisasi')
    - `waktu_datang` & `waktu_selesai` (DATETIME)
    - `status` (ENUM: 'waiting', 'in_progress', 'completed')
2. **Detail Table Per Kunjungan**:
    - `pregnancy_records` (Data Bumil): Usia kehamilan (HPHT/LILA), tekanan darah, tinggi fundus, tindakan.
    - `child_records` (Data Anak): Berat/tinggi badan, suhu, tindakan/edukasi.
    - `immunization_records` (Imunisasi): Jenis imunisasi, dosis, lokasi suntik.
    - `general_records` (Kunjungan Umum): Keluhan ringkas dan saran.
3. **Rekam Medis & Resep (`tambah_data` & `obat_pemeriksaan`)**: Menampung diagnosa, tindakan detail, total biaya, dan relasi obat per pemeriksaan.

### Contoh Implementasi Kueri (Eloquent)

- **Membuat Kunjungan Baru**:

```php
$visit = Visit::create([
    'patient_id' => $pasien->id,
    'bidan_id' => auth()->id(),
    'jenis_kunjungan' => 'hamil',
    'waktu_datang' => now(),
    'status' => 'waiting',
]);

$pregnancyRecord = PregnancyRecord::create([
    'visit_id' => $visit->id,
    'usia_kehamilan' => 28,
    'tekanan_darah' => '120/80',
    'berat_badan' => 65,
    'tinggi_fundus' => 28,
    'keluhan_utama' => 'Mual ringan',
    'tindakan_saran' => 'Istirahat cukup, minum vitamin',
]);
```

- **Mengambil Riwayat Pasien Beserta Relasi**:

```php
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
```

---

## Fitur Utama Aplikasi

1. **Public Landing Pages**: Halaman profil klinik, daftar layanan, tim medis, jam operasional, dan galeri fasilitas.
2. **Receptionist Area (`/administrasi`)**:
    - **Manajemen Pasien**: Registrasi pasien baru, pencarian pasien, riwayat cetak rekam medis pasien.
    - **Pencatatan Kunjungan (Visits)**: Pendaftaran antrean pasien berdasarkan jenis kunjungan.
    - **Manajemen Obat**: Manajemen stok obat, kategori, dan harga.
3. **Management Area (`/management`)**:
    - **Dashboard Eksekutif**: Grafik pertumbuhan pasien, tingkat retensi, dan performa klinik secara real-time.
    - **Business Analytics**: Laporan jam sibuk kunjungan, tren pendapatan bulanan, diagnosa penyakit teratas, serta identifikasi pasien berisiko churn (tidak berkunjung kembali).
    - **Ekspor Data**: Fitur ekspor laporan ke Excel (melalui PhpSpreadsheet) dan cetak PDF (melalui Snappy/wkhtmltopdf).

---

## Keamanan Data Pasien (NIK Protection)

Sistem mengimplementasikan perlindungan terhadap Nomor Induk Kependudukan (NIK) pasien dengan 4 layer pengamanan sesuai ketentuan UU PDP:

### 1. Enkripsi Database Level

NIK disimpan terenkripsi menggunakan AES-256-CBC bawaan Laravel (menggunakan `APP_KEY` sebagai kunci utama).

```php
// Otomatis terenkripsi saat disimpan
$pasien->nik = '3201234567891234';
$pasien->save();

// Otomatis terdekripsi saat diakses lewat model
echo $pasien->nik; // Output: 3201234567891234
```

> [!IMPORTANT]
> Jangan pernah mengubah `APP_KEY` di file `.env` setelah database terisi data riil, karena akan menyebabkan kegagalan dekripsi data lama.

### 2. Masking NIK di Tampilan UI

NIK disamarkan secara otomatis di antarmuka publik/umum.

```php
// Output: 3201***********34
echo $pasien->nik_masked;
```

### 3. Role-Based Access Control (RBAC)

Hanya role yang berwenang (`admin`, `doctor`, `nurse`, `staff`) yang diperbolehkan mengakses NIK secara penuh. Role `receptionist` atau tamu hanya melihat NIK yang ter-masking.

```php
// Gunakan nik_secure untuk pengecekan dinamis berdasarkan hak akses login
echo $pasien->nik_secure;
```

Di routes, gunakan middleware proteksi:

```php
Route::get('/pasien/{id}/full-data', [PasienSecureController::class, 'show'])
    ->middleware(['auth', 'check.nik.access']);
```

### 4. Audit Trail Logging

Setiap akses NIK penuh dicatat secara detail pada `storage/logs/laravel.log`:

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

---

## Stress Testing & Optimasi Database

Aplikasi dilengkapi dengan CLI tool untuk melakukan simulasi data skala besar guna menguji beban server dan database.

### Daftar Perintah CLI (Command Reference)

| Perintah                             | Deskripsi                                                       |
| ------------------------------------ | --------------------------------------------------------------- |
| `php artisan stress:test run`        | Menjalankan simulasi data (generate data dummy skala besar).    |
| `php artisan stress:test status`     | Melihat performa saat ini dan pemakaian disk database.          |
| `php artisan stress:test clean`      | Menghapus seluruh data test simulasi.                           |
| `php artisan stress:optimize add`    | Menambahkan optimalisasi index database pada tabel-tabel utama. |
| `php artisan stress:optimize remove` | Menghapus index optimalisasi database.                          |
| `php artisan stress:optimize check`  | Memeriksa ketersediaan indeks aktif.                            |
| `php artisan stress:benchmark all`   | Melakukan uji benchmark query, search, dan pagination.          |

### Interpretasi Performa Response Time

- **Sangat Cepat (< 10ms)**: Query sederhana dengan indeks yang tepat.
- **Normal (10ms - 100ms)**: Batas wajar untuk pagination, relasi database, atau pencarian kompleks.
- **Lambat (> 200ms)**: Membutuhkan optimasi query, penambahan indeks (`stress:optimize add`), atau eager loading (`with()`).

---

## Kebutuhan Sistem & Instalasi Lokal

### Prasyarat System

- **PHP**: versi `8.1` atau lebih tinggi
- **Database**: MySQL/MariaDB (Laragon direkomendasikan di Windows)
- **Composer** & **Node.js** (NPM)
- **wkhtmltopdf** (dibutuhkan untuk Snappy PDF)

### Langkah Instalasi Cepat

1. **Clone & Masuk ke Proyek**:
    ```bash
    git clone <repository-url> MutiaraBunda
    cd MutiaraBunda
    ```
2. **Instal Dependensi**:
    ```bash
    composer install
    npm install
    ```
3. **Setup Environment**:
   Copy `.env.example` ke `.env` lalu sesuaikan konfigurasi database Anda.
4. **Generate Key & Migrasi Database**:
    ```bash
    php artisan key:generate
    php artisan migrate --seed
    ```
5. **Kompilasi Aset & Jalankan Server**:
    ```bash
    npm run dev
    # di terminal terpisah
    php artisan serve
    ```

---

## Panduan Penggunaan Terminal di Windows & Laragon

Jika Anda menemui masalah `"php is not recognized"` di Windows, silakan ikuti salah satu opsi solusi berikut:

### Opsi 1: Gunakan Laragon Terminal (Sangat Direkomendasikan)

1. Klik kanan pada ikon **Laragon** di system tray (pojok kanan bawah taskbar Windows).
2. Pilih **Terminal** atau **Cmder**.
3. Terminal akan terbuka dengan path PHP yang sudah dikonfigurasi secara otomatis oleh Laragon.
4. Masuk ke folder proyek dan jalankan perintah:
    ```bash
    cd MutiaraBunda
    php artisan stress:test run
    ```

### Opsi 2: Menggunakan Full Path PHP

Ganti perintah `php` dengan full path ke file executable PHP milik Laragon di PowerShell/CMD Anda:

```powershell
c:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe artisan stress:test run
```

_(Sesuaikan folder `php-8.x.x` dengan versi PHP yang ada di `C:\laragon\bin\php\`)._

### Opsi 3: Daftarkan PHP ke Environment Variables (PATH)

1. Tekan `Win + R`, ketik `sysdm.cpl` lalu tekan Enter.
2. Masuk ke tab **Advanced** -> klik **Environment Variables**.
3. Cari variabel bernama **Path** di bagian _System variables_, lalu klik **Edit**.
4. Klik **New** dan tambahkan path ke folder PHP Anda, contoh: `C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64`.
5. Restart aplikasi Terminal/PowerShell Anda untuk menerapkan perubahan.

---

## Panduan Troubleshooting & Perbaikan Error

### Error: "Out of Memory" saat Stress Testing

Hal ini disebabkan oleh batas alokasi memori PHP yang kecil saat memproses ratusan ribu data di memory.

- **Solusi**: Ubah batas memori di file `php.ini` Anda:
    ```ini
    memory_limit = 512M
    ```
    Atau batasi batch size pengisian data pada seeder.

### Error: "Lock wait timeout exceeded"

Hal ini terjadi karena transaksi database yang berjalan terlalu lama dan mengunci tabel.

- **Solusi**: Tingkatkan timeout transaksi database di MySQL console:
    ```sql
    SET GLOBAL innodb_lock_wait_timeout = 300;
    ```

### Masalah: Performa Query Lambat (N+1 Problem)

- **Penyebab**: Memanggil relasi relasional di dalam perulangan (loop) tanpa melakukan pemuatan relasi di awal.
- **Solusi (Eager Loading)**:

    ```php
    // BAD
    $pasien = Pasien::all();
    foreach ($pasien as $p) { echo $p->visits->count(); }

    // GOOD
    $pasien = Pasien::with('visits')->get();
    foreach ($pasien as $p) { echo $p->visits->count(); }
    ```

---

**Last Updated:** Juni 2026  
**Developer Team Klinik Mutiara Bunda**
