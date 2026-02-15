# 📝 WORKSHEET STRESS TEST - CATATAN TESTING

**Nama Tester:** ************\_************  
**Tanggal:** ************\_************  
**Waktu Mulai:** ************\_************  
**Waktu Selesai:** ************\_************

---

## ✅ CHECKLIST PERSIAPAN

- [ ] Laragon sudah nyala (Apache & MySQL hijau)
- [ ] Terminal Laragon sudah dibuka
- [ ] Sudah di folder project: `C:\laragon\www\MutiaraBunda`
- [ ] Test command: `php artisan --version` → Berhasil ✅

---

## 📊 LANGKAH 1: STATUS AWAL DATABASE

**Command:** `php artisan stress:test status`

### Hasil SEBELUM Stress Test:

```
Jumlah Pasien:          _________
Jumlah Pemeriksaan:     _________
Jumlah Visits:          _________
Total Records:          _________
Database Size:          _________ MB
```

**Waktu dicatat:** **:** WIB

---

## 🏗️ LANGKAH 2: GENERATE DATA TEST

**Command:** `php artisan stress:test run`

### Progress & Hasil:

| Proses               | Target | Waktu (detik) | Status                |
| -------------------- | ------ | ------------- | --------------------- |
| Generate Pasien      | 25,000 | ****\_****    | ⬜ Belum / ✅ Selesai |
| Generate Pemeriksaan | 50,000 | ****\_****    | ⬜ Belum / ✅ Selesai |
| Generate Visits      | 30,000 | ****\_****    | ⬜ Belum / ✅ Selesai |

**Total Waktu Generate:** ****\_**** detik (**\_** menit)  
**Memory Digunakan:** ****\_**** MB

**Status:** ⬜ Berhasil / ⬜ Error

**Jika Error, catat pesan error:**

```
_______________________________________________________________
_______________________________________________________________
```

---

## 📊 LANGKAH 3: STATUS SETELAH GENERATE

**Command:** `php artisan stress:test status`

### Hasil SETELAH Stress Test:

```
Jumlah Pasien:          _________
Jumlah Pemeriksaan:     _________
Jumlah Visits:          _________
Total Records:          _________
Database Size:          _________ MB
```

### Perhitungan Peningkatan:

```
Pasien naik:        _________ (dari ___ jadi ___)
Pemeriksaan naik:   _________ (dari ___ jadi ___)
Visits naik:        _________ (dari ___ jadi ___)
Database size naik: _________ MB (dari ___ MB jadi ___ MB)
```

**Waktu dicatat:** **:** WIB

---

## 🔬 LANGKAH 4: BENCHMARK TANPA OPTIMASI

**Command:** `php artisan stress:benchmark all`

### Test 1: Basic Queries (SEBELUM Optimasi)

| Query                    | Records | Waktu (ms) | Penilaian                    |
| ------------------------ | ------- | ---------- | ---------------------------- |
| Count All Pasien         | 25,xxx  | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Get 100 Pasien           | 100     | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Get 100 (Select Limited) | 100     | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Find by ID               | 1       | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Where (Gender=L)         | 100     | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |

### Test 2: Pagination (SEBELUM Optimasi)

| Page Size     | Total  | Waktu (ms) | Penilaian                    |
| ------------- | ------ | ---------- | ---------------------------- |
| 10 per page   | 25,xxx | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| 50 per page   | 25,xxx | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| 100 per page  | 25,xxx | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| 500 per page  | 25,xxx | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| 1000 per page | 25,xxx | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |

### Test 3: Search Operations (SEBELUM Optimasi)

| Search Type        | Found  | Waktu (ms) | Penilaian                    |
| ------------------ | ------ | ---------- | ---------------------------- |
| LIKE Search (nama) | \_\_\_ | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Multiple WHERE     | \_\_\_ | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Date Range         | \_\_\_ | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |

### Test 4: Relations (SEBELUM Optimasi)

| Relation Test         | Queries/Records | Waktu (ms) | Penilaian                    |
| --------------------- | --------------- | ---------- | ---------------------------- |
| Without Eager Loading | \_\_\_ queries  | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| With Eager Loading    | \_\_\_ queries  | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Join Query            | \_\_\_          | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |
| Count Relations       | \_\_\_          | ****\_**** | 🟢 Cepat / 🟡 OK / 🔴 Lambat |

**Waktu dicatat:** **:** WIB

---

## ⚡ LANGKAH 5: OPTIMASI DATABASE

**Command:** `php artisan stress:optimize add`

### Hasil Optimasi:

```
Jumlah Index Ditambahkan:   _________ indexes
Waktu Proses:               _________ detik
Status:                     ⬜ Berhasil / ⬜ Error
```

**Index yang Ditambahkan:**

- [ ] pasien.idx_nama
- [ ] pasien.idx_tanggal_lahir
- [ ] pasien.idx_jenis_kelamin
- [ ] pasien.idx_created_at
- [ ] tambah_data.idx_id_pasien
- [ ] tambah_data.idx_tanggal_periksa
- [ ] tambah_data.idx_status
- [ ] tambah_data.idx_diagnosa
- [ ] visits.idx_patient_id
- [ ] visits.idx_bidan_id
- [ ] visits.idx_waktu_datang
- [ ] visits.idx_status
- [ ] visits.idx_jenis_kunjungan

**Waktu dicatat:** **:** WIB

---

## 🚀 LANGKAH 6: BENCHMARK DENGAN OPTIMASI

**Command:** `php artisan stress:benchmark all`

### Test 1: Basic Queries (SETELAH Optimasi)

| Query             | Waktu SEBELUM | Waktu SETELAH | Peningkatan            |
| ----------------- | ------------- | ------------- | ---------------------- |
| Count All Pasien  | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| Get 100 Pasien    | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| Get 100 (Limited) | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| Find by ID        | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| Where (Gender=L)  | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |

### Test 2: Pagination (SETELAH Optimasi)

| Page Size     | Waktu SEBELUM | Waktu SETELAH | Peningkatan            |
| ------------- | ------------- | ------------- | ---------------------- |
| 10 per page   | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| 50 per page   | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| 100 per page  | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| 500 per page  | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| 1000 per page | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |

### Test 3: Search Operations (SETELAH Optimasi)

| Search Type    | Waktu SEBELUM | Waktu SETELAH | Peningkatan            |
| -------------- | ------------- | ------------- | ---------------------- |
| LIKE Search    | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| Multiple WHERE | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |
| Date Range     | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X lebih cepat |

### Test 4: Relations (SETELAH Optimasi)

| Test                  | Waktu SEBELUM | Waktu SETELAH | Peningkatan |
| --------------------- | ------------- | ------------- | ----------- |
| Without Eager Loading | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X  |
| With Eager Loading    | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X  |
| Join Query            | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X  |
| Count Relations       | **\_\_\_** ms | **\_\_\_** ms | **\_\_** X  |

**Waktu dicatat:** **:** WIB

---

## 📊 ANALISA HASIL

### Rata-rata Peningkatan Performa:

```
Basic Queries:      _________ X lebih cepat
Pagination:         _________ X lebih cepat
Search Operations:  _________ X lebih cepat
Relations:          _________ X lebih cepat
```

### Query Paling Lambat SEBELUM Optimasi:

1. ************\_************ : **\_\_\_\_** ms
2. ************\_************ : **\_\_\_\_** ms
3. ************\_************ : **\_\_\_\_** ms

### Query Paling Cepat Improvement:

1. ************\_************ : **\_\_\_\_** X lebih cepat
2. ************\_************ : **\_\_\_\_** X lebih cepat
3. ************\_************ : **\_\_\_\_** X lebih cepat

### Kesimpulan Utama:

```
Optimasi dengan INDEX memberikan peningkatan performa rata-rata:
________ X lebih cepat

Query yang paling terbantu dengan INDEX:
_____________________________________________________________

Strategi pagination terbaik untuk project ini:
⬜ 50 per page
⬜ 100 per page
⬜ 200 per page
Karena: ___________________________________________________
```

---

## 🧹 LANGKAH 7: CLEAN UP

**Command:** `php artisan stress:test clean`

### Hasil Clean Up:

```
Data Pasien dihapus:        _________
Data Pemeriksaan dihapus:   _________
Data Visits dihapus:        _________
Waktu proses:               _________ detik
Status:                     ⬜ Berhasil / ⬜ Error
```

**Verifikasi (php artisan stress:test status):**

```
Database kembali ke kondisi awal: ⬜ Ya / ⬜ Tidak
```

**Waktu dicatat:** **:** WIB

---

## 🎯 TEMUAN & REKOMENDASI

### Problem yang Ditemukan:

1. **Problem:** ************************\_************************
   **Lokasi:** ************************\_************************
   **Severity:** ⬜ Critical / ⬜ High / ⬜ Medium / ⬜ Low
   **Solusi:** ************************\_************************

2. **Problem:** ************************\_************************
   **Lokasi:** ************************\_************************
   **Severity:** ⬜ Critical / ⬜ High / ⬜ Medium / ⬜ Low
   **Solusi:** ************************\_************************

3. **Problem:** ************************\_************************
   **Lokasi:** ************************\_************************
   **Severity:** ⬜ Critical / ⬜ High / ⬜ Medium / ⬜ Low
   **Solusi:** ************************\_************************

### Rekomendasi Optimasi untuk Project:

**High Priority:**

- [ ] ***
- [ ] ***
- [ ] ***

**Medium Priority:**

- [ ] ***
- [ ] ***

**Low Priority:**

- [ ] ***
- [ ] ***

### Best Practices yang Akan Diterapkan:

- [ ] Selalu gunakan pagination (max \_\_\_\_ items per page)
- [ ] Gunakan eager loading untuk relations
- [ ] Tambahkan index pada kolom: **************\_\_\_**************
- [ ] Cache query results yang sering diakses
- [ ] Monitor slow queries dengan Laravel Debugbar
- [ ] Lakukan stress test sebelum production
- [ ] ***

---

## 📝 CATATAN TAMBAHAN

### Kendala yang Dihadapi:

```
_________________________________________________________________
_________________________________________________________________
_________________________________________________________________
```

### Hal Baru yang Dipelajari:

```
_________________________________________________________________
_________________________________________________________________
_________________________________________________________________
```

### Next Actions:

1. ***
2. ***
3. ***

---

## ✅ SIGN OFF

**Testing Completed:** ⬜ Ya / ⬜ Tidak  
**All Data Cleaned:** ⬜ Ya / ⬜ Tidak  
**Report Complete:** ⬜ Ya / ⬜ Tidak

**Signature:** ************\_************  
**Date:** ************\_************

---

## 📚 REFERENSI

- Tutorial: [TUTORIAL_STRESS_TEST_PEMULA.md](TUTORIAL_STRESS_TEST_PEMULA.md)
- Quick Start: [QUICK_START.md](QUICK_START.md)
- Full Guide: [STRESS_TEST_GUIDE.md](STRESS_TEST_GUIDE.md)
- Implementation: [STRESS_TEST_IMPLEMENTATION.md](STRESS_TEST_IMPLEMENTATION.md)

---

**🎉 SELAMAT! Anda sudah menyelesaikan Stress Testing!**
