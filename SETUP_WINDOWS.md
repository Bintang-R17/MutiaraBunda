# 🪟 CARA JALANKAN DI WINDOWS/LARAGON

## ❌ MASALAH: "php is not recognized"

Jika Anda mendapat error ini:

```
php : The term 'php' is not recognized...
```

**Penyebab:** PHP tidak ada di PATH Windows Anda.

---

## ✅ SOLUSI 1: Gunakan Laragon Terminal (RECOMMENDED)

### Langkah-langkah:

1. **Buka Laragon Terminal:**
    - Klik kanan icon **Laragon** di system tray (pojok kanan bawah taskbar)
    - Pilih **Terminal** atau **Cmder**

    ![Laragon Menu](https://i.imgur.com/example.png)

2. **Terminal Laragon akan terbuka** dengan PHP sudah siap!

3. **Langsung jalankan command:**

    ```bash
    php artisan stress:test run
    ```

    ✅ **Akan berhasil!** Laragon Terminal sudah set PATH otomatis.

---

## ✅ SOLUSI 2: Gunakan Full Path PHP

Jika Anda tetap mau pakai PowerShell biasa:

### Cari dulu dimana PHP Anda:

Biasanya di:

- `C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe`
- `C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe`
- `C:\laragon\bin\php\php-8.3.0-Win32-vs16-x64\php.exe`

### Cara cek folder PHP Anda:

1. Buka File Explorer
2. Pergi ke `C:\laragon\bin\php\`
3. Lihat nama folder PHP Anda
4. Salin full path-nya

### Pakai Full Path:

Ganti semua command `php` dengan full path:

**❌ SEBELUM (error):**

```powershell
php artisan stress:test run
```

**✅ SESUDAH (berhasil):**

```powershell
c:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:test run
```

### Contoh Semua Command:

```powershell
# Status
c:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:test status

# Generate data
c:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:test run

# Optimize
c:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:optimize add

# Benchmark
c:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:benchmark all

# Clean up
c:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe artisan stress:test clean
```

**💡 TIP:** Ini panjang banget! Makanya pakai **Solusi 1** lebih baik!

---

## ✅ SOLUSI 3: Tambahkan PHP ke PATH (Advanced)

Jika Anda mau `php` bekerja di terminal mana saja:

### Windows 10/11:

1. **Buka System Properties:**
    - Tekan `Win + R`
    - Ketik: `sysdm.cpl`
    - Enter

2. **Environment Variables:**
    - Tab **Advanced**
    - Klik **Environment Variables**

3. **Edit PATH:**
    - Di **User variables** atau **System variables**
    - Cari **Path**
    - Klik **Edit**

4. **Tambahkan Path PHP:**
    - Klik **New**
    - Masukkan: `C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64`
    - (Sesuaikan dengan versi PHP Anda)
    - Klik **OK** semua

5. **Restart PowerShell** atau terminal Anda

6. **Test:**

    ```powershell
    php --version
    ```

    ✅ Jika muncul versi PHP → Berhasil!

---

## 🎯 CARA TERCEPAT & TERMUDAH

### Untuk Pemula → Gunakan **SOLUSI 1**

**Kenapa?**

- ✅ Paling mudah (cuma 2 klik)
- ✅ Tidak perlu setting apa-apa
- ✅ Laragon sudah set semuanya otomatis
- ✅ Terminal warna-warni, enak dilihat

### Step-by-step:

```
1. Buka Laragon (icon di taskbar)
   ├─ Pastikan Apache & MySQL hijau (nyala)
   └─ Jika belum, klik "Start All"

2. Klik kanan icon Laragon
   └─ Pilih "Terminal" atau "Cmder"

3. Terminal terbuka → Langsung ketik:
   └─ php artisan stress:test run

4. DONE! ✅
```

---

## 📋 QUICK REFERENCE - LARAGON TERMINAL

Setelah buka **Laragon Terminal**, gunakan command ini:

### Generate Data Test (25,000)

```bash
php artisan stress:test run
```

### Lihat Status Database

```bash
php artisan stress:test status
```

### Optimasi Database (Tambah Index)

```bash
php artisan stress:optimize add
```

### Test Performa (Benchmark)

```bash
php artisan stress:benchmark all
```

### Bersihkan Data Test

```bash
php artisan stress:test clean
```

---

## 🆘 TROUBLESHOOTING

### Problem 1: Terminal Laragon tidak ada menu

**Solusi:**

- Restart Laragon
- Atau install Cmder: Laragon Menu → Tools → Cmder

### Problem 2: Terminal buka tapi bukan di folder project

**Solusi:**

```bash
cd C:\laragon\www\MutiaraBunda
```

### Problem 3: Command artisan tidak ditemukan

**Solusi:**

```bash
# Cek dulu di folder mana sekarang
pwd

# Pindah ke folder project
cd C:\laragon\www\MutiaraBunda

# Cek ada file artisan
ls artisan
```

### Problem 4: Laravel Terminal di VS Code

**Jika pakai VS Code:**

1. Buka VS Code
2. Terminal → New Terminal
3. Akan otomatis di folder project
4. Tapi tetap perlu pakai Laragon Terminal atau full path PHP

---

## 💡 TIPS & TRICKS

### Tip 1: Akses Cepat Laragon Terminal

Buat shortcut:

1. Klik kanan icon Laragon
2. Pin to taskbar
3. Klik kanan taskbar icon
4. Pin "Terminal" ke menu

### Tip 2: Alias untuk Command Panjang (PowerShell)

Jika tetap pakai PowerShell biasa:

```powershell
# Buat alias di PowerShell profile
notepad $PROFILE

# Tambahkan baris ini:
Set-Alias php 'C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe'

# Save & restart PowerShell
```

### Tip 3: One-Click Terminal

Buat shortcut di desktop:

1. Klik kanan Desktop → New → Shortcut
2. Target: `C:\laragon\laragon.exe terminal`
3. Name: "Laragon Terminal"
4. Double-click untuk buka terminal langsung!

---

## 📸 VISUAL GUIDE

### Cara Buka Laragon Terminal:

```
1. Lihat pojok kanan bawah taskbar Windows
   └─ Icon Laragon (logo L biru)

2. Klik kanan icon tersebut
   └─ Menu muncul

3. Pilih salah satu:
   ├─ "Terminal" (cmd style)
   └─ "Cmder" (fancy terminal with colors)

4. Terminal terbuka di folder:
   └─ C:\laragon\www

5. Pindah ke project:
   └─ cd MutiaraBunda

6. Jalankan command:
   └─ php artisan stress:test run
```

---

## ✅ CHECKLIST SETUP

Pastikan semua ini OK sebelum testing:

- [ ] Laragon terinstall
- [ ] Laragon sudah dibuka
- [ ] Apache & MySQL hijau (nyala)
- [ ] Bisa buka Laragon Terminal
- [ ] Di folder project: `C:\laragon\www\MutiaraBunda`
- [ ] Command `php --version` berhasil di Laragon Terminal
- [ ] Command `php artisan list` berhasil

**Jika semua ✅ → Siap stress testing!**

---

## 🚀 QUICK START (SETELAH SETUP OK)

Buka **Laragon Terminal** lalu jalankan:

```bash
# 1. Generate 25,000 data
php artisan stress:test run

# 2. Optimasi database
php artisan stress:optimize add

# 3. Test performa
php artisan stress:benchmark all

# 4. Lihat hasilnya! 🎉
```

---

## 📚 NEXT STEPS

Setelah berhasil setup:

1. ✅ Baca: [TUTORIAL_STRESS_TEST_PEMULA.md](TUTORIAL_STRESS_TEST_PEMULA.md)
2. ✅ Practice dengan tutorial step-by-step
3. ✅ Isi worksheet: [WORKSHEET_STRESS_TEST.md](WORKSHEET_STRESS_TEST.md)

---

**💡 INGAT:** Selalu gunakan **Laragon Terminal**, bukan PowerShell biasa!

**🎉 Selamat Testing!**
