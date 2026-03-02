# 🔒 SECURITY FIX - URGENT DEPLOYMENT GUIDE

## ⚠️ MASALAH KEAMANAN YANG SUDAH DIPERBAIKI:

❌ **SEBELUM:** Sistem administrasi terbuka tanpa login (siapa saja bisa akses `/administrasi` dan `/management`)
✅ **SESUDAH:** Semua route administrasi dan management dilindungi dengan authentication

---

## 📝 PERUBAHAN YANG SUDAH DIBUAT:

### 1. **User Authentication System**

- ✅ Login Controller (`app/Http/Controllers/Auth/LoginController.php`)
- ✅ Login View (`resources/views/auth/login.blade.php`)
- ✅ Route login/logout di `routes/web.php`

### 2. **Database & Migration**

- ✅ Fix migration users table (`database/migrations/2014_10_12_000000_create_users_table.php`)
    - Password field diperlebar (untuk bcrypt hash)
    - Tambah field `role` (admin, receptionist, staff)
    - Tambah `remember_token` dan `timestamps`

### 3. **User Seeder**

- ✅ Password di-hash dengan bcrypt
- ✅ Credential default:
    - **Admin:** `username: admin` / `password: admin123`
    - **Receptionist:** `username: receptionist` / `password: recep123`
    - **Staff:** `username: staff` / `password: staff123`

### 4. **Route Protection**

- ✅ Route `/administrasi/*` → Protected (butuh login)
- ✅ Route `/management/*` → Protected (butuh login)
- ✅ Route `/` (landing page) → Tetap public

### 5. **User Model**

- ✅ Update fillable untuk `username` dan `role`
- ✅ Tambah method untuk AdminLTE integration

### 6. **AdminLTE Config**

- ✅ Enable user menu dengan foto avatar
- ✅ Enable role description
- ✅ Logout button otomatis tersedia

---

## 🚀 CARA DEPLOY KE HOSTING (URGENT!):

### **Step 1: Upload Code ke Hosting**

**Via FTP/FileZilla:**

```
Upload files:
- app/Http/Controllers/Auth/LoginController.php
- app/Models/User.php
- database/migrations/2014_10_12_000000_create_users_table.php
- database/seeders/UserSeeder.php
- resources/views/auth/login.blade.php
- routes/web.php
- config/adminlte.php
```

**Via Git:**

```bash
# Di localhost
git add .
git commit -m "Security fix: Add authentication system"
git push origin main

# Di hosting (SSH)
cd /home/u201396686/domains/bpmmutiarabunda.com/Hehe
git pull origin main
```

---

### **Step 2: Migrate & Seed Database**

**Via SSH Terminal Hostinger:**

```bash
cd /home/u201396686/domains/bpmmutiarabunda.com/Hehe

# Backup database dulu (PENTING!)
# Lalu jalankan migration fresh + seed
php artisan migrate:fresh --seed

# Atau jika tidak mau hapus data lama:
php artisan migrate:rollback --step=1
php artisan migrate
php artisan db:seed --class=UserSeeder
```

⚠️ **PERINGATAN:** `migrate:fresh` akan **HAPUS SEMUA DATA**! Lakukan backup dulu kalau ada data penting.

---

### **Step 3: Test Login**

1. Buka: `https://bpmmutiarabunda.com/login`
2. Login dengan:
    - **Username:** `admin`
    - **Password:** `admin123`
3. Setelah login berhasil → Redirect ke dashboard management

---

### **Step 4: Test Proteksi Route**

1. Logout dari sistem
2. Coba akses langsung: `https://bpmmutiarabunda.com/administrasi`
3. **Harus redirect ke login page** ✅

---

## 🔐 DEFAULT CREDENTIALS:

| Username     | Password | Role         | Akses                               |
| ------------ | -------- | ------------ | ----------------------------------- |
| admin        | admin123 | Admin        | Management Dashboard + Administrasi |
| receptionist | recep123 | Receptionist | Administrasi Only                   |
| staff        | staff123 | Staff        | Administrasi Only                   |

⚠️ **SEGERA GANTI PASSWORD** setelah login pertama kali!

---

## 🎯 FITUR YANG DITAMBAHKAN:

### **Login Page**

- ✅ Modern UI dengan gradient design
- ✅ Remember me checkbox
- ✅ Error message yang jelas
- ✅ Link kembali ke home page

### **User Menu (AdminLTE)**

- ✅ Avatar dengan initial username
- ✅ Display role (Admin/Receptionist/Staff)
- ✅ Logout button

### **Security**

- ✅ Password hashing dengan bcrypt
- ✅ Session management
- ✅ CSRF protection
- ✅ Remember token

---

## ⚡ QUICK COMMANDS (Copy-Paste):

### **Deploy ke Hosting via SSH:**

```bash
# 1. Masuk ke folder project
cd /home/u201396686/domains/bpmmutiarabunda.com/Hehe

# 2. Pull code terbaru (jika pakai Git)
git pull origin main

# 3. Backup database
# (Lakukan manual via phpMyAdmin atau mysqldump)

# 4. Migrate & seed
php artisan migrate:fresh --seed

# 5. Clear cache
php artisan config:clear
php artisan route:clear
php artisan view:clear

# 6. Test
echo "Login ke https://bpmmutiarabunda.com/login dengan admin/admin123"
```

---

## 🆘 TROUBLESHOOTING:

### **Problem: "Too many redirects" atau redirect loop**

**Solution:**

```bash
php artisan config:clear
php artisan route:clear
php artisan cache:clear
```

### **Problem: "Class 'Hash' not found"**

**Solution:**
Pastikan file `UserSeeder.php` sudah di-upload dengan benar.

### **Problem: Login gagal terus**

**Solution:**

1. Cek database: apakah password sudah di-hash?

    ```sql
    SELECT id, username, password FROM users;
    ```

    Password harus dimulai dengan `$2y$` (bcrypt)

2. Jika password masih plain text:
    ```bash
    php artisan db:seed --class=UserSeeder --force
    ```

### **Problem: Setelah login, redirect ke halaman error**

**Solution:**
Cek route di `config/adminlte.php`:

- `dashboard_url` → harus `management.dashboard`
- `logout_url` → harus `logout`

---

## 📊 CHECKLIST DEPLOY:

- [ ] Upload semua file yang diubah
- [ ] Rename folder views: `Admin` → `admin` (case-sensitivity fix)
- [ ] Backup database
- [ ] Run `php artisan migrate:fresh --seed`
- [ ] Test login: `/login`
- [ ] Test proteksi: coba akses `/administrasi` tanpa login
- [ ] Test logout
- [ ] Ganti password default
- [ ] Test upload gambar (storage symlink sudah dibuat ✅)

---

## 🎉 DONE!

Sistem sudah aman sekarang! Tidak ada lagi akses terbuka ke administrasi dan management.

**SEGERA DEPLOY KE HOSTING!**

---

## 📱 CONTACT:

Jika ada masalah saat deploy, pastikan:

1. Semua file sudah terupload
2. Migration & seed sudah dijalankan
3. Cache sudah di-clear
4. Credential login benar

Good luck! 🚀
