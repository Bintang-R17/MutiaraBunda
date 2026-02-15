# ❌ ERROR: "php is not recognized" - SOLUSI CEPAT

## 🚨 Anda Mendapat Error Ini?

```
PS C:\laragon\www\MutiaraBunda> php artisan stress:test run
php : The term 'php' is not recognized as the name of a cmdlet, function...
```

---

## ✅ SOLUSI TERCEPAT (30 DETIK)

### 🎯 Gunakan Laragon Terminal

**Langkah 1:** Klik kanan icon **Laragon** di pojok kanan bawah taskbar

**Langkah 2:** Pilih **"Terminal"** atau **"Cmder"**

**Langkah 3:** Terminal terbuka → Ketik:

```bash
php artisan stress:test run
```

**✅ BERHASIL!**

---

## 📋 SEMUA COMMAND LENGKAP

Copy-paste semua command ini di **Laragon Terminal**:

```bash
# 1. Lihat status database
php artisan stress:test status

# 2. Generate 25,000 data test
php artisan stress:test run

# 3. Optimasi database (tambah index)
php artisan stress:optimize add

# 4. Test performa
php artisan stress:benchmark all

# 5. Bersihkan data test
php artisan stress:test clean
```

---

## 🤔 Kenapa Harus Pakai Laragon Terminal?

| PowerShell Biasa      | Laragon Terminal           |
| --------------------- | -------------------------- |
| ❌ PHP tidak dikenali | ✅ PHP langsung jalan      |
| ❌ Perlu setup PATH   | ✅ Sudah setup otomatis    |
| ❌ Command panjang    | ✅ Command pendek          |
| ⚫ Hitam putih        | 🎨 Colorful (enak dilihat) |

---

## 📺 VISUAL GUIDE

```
┌─────────────────────────────────────────┐
│  Windows Taskbar (pojok kanan bawah)   │
│                                         │
│  [WiFi] [Sound] [Battery] [🔵Laragon]  │ ← Cari icon ini
└─────────────────────────────────────────┘

Klik kanan icon 🔵Laragon
         ↓
   Menu muncul:

   📋 Menu
   ├─ Start All
   ├─ Stop All
   ├─ ⭐ Terminal      ← KLIK INI!
   ├─ ⭐ Cmder         ← ATAU INI!
   ├─ www
   └─ Database

Terminal terbuka → Siap pakai!
```

---

## 🆘 Laragon Terminal Tidak Ada?

### Solusi A: Restart Laragon

1. Klik kanan icon Laragon → Exit
2. Buka lagi Laragon
3. Coba lagi klik kanan → Terminal

### Solusi B: Install Cmder

1. Laragon Menu → Tools → Cmder
2. Install Cmder
3. Restart Laragon

### Solusi C: Pakai Full Path (Not recommended)

Jika tetap mau pakai PowerShell biasa:

```powershell
C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:test run
```

_(Sesuaikan dengan versi PHP Anda)_

---

## 🎯 QUICK START SETELAH BUKA TERMINAL

Setelah **Laragon Terminal terbuka**, ikuti ini:

```bash
# Step 1: Pastikan di folder yang benar
cd C:\laragon\www\MutiaraBunda

# Step 2: Test command
php artisan --version
# ✅ Kalau muncul "Laravel Framework..." = OK!

# Step 3: Jalankan stress test
php artisan stress:test run

# 🎉 DONE!
```

---

## 📚 DOKUMENTASI LENGKAP

| File                                                                 | Untuk Apa?                            |
| -------------------------------------------------------------------- | ------------------------------------- |
| **[SETUP_WINDOWS.md](SETUP_WINDOWS.md)**                             | Panduan lengkap setup Windows/Laragon |
| **[TUTORIAL_STRESS_TEST_PEMULA.md](TUTORIAL_STRESS_TEST_PEMULA.md)** | Tutorial step-by-step stress testing  |
| **[CHEAT_SHEET.md](CHEAT_SHEET.md)**                                 | Command reference cepat               |
| **[README_STRESS_TEST.md](README_STRESS_TEST.md)**                   | Index semua dokumentasi               |

---

## ✅ CHECKLIST

Sebelum mulai testing:

- [ ] Laragon dibuka
- [ ] Apache & MySQL hijau (nyala)
- [ ] Buka **Laragon Terminal** (bukan PowerShell biasa!)
- [ ] Command `php artisan --version` berhasil
- [ ] Di folder: `C:\laragon\www\MutiaraBunda`

**Jika semua ✅ → Siap stress testing!**

---

## 💡 REMEMBER

**✅ DO:** Pakai **Laragon Terminal**  
**❌ DON'T:** Pakai PowerShell/CMD biasa

**🚀 Happy Testing!**
