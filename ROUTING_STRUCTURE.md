# 🗺️ Routing Structure - Mutiara Bunda Clinic

## 📋 Overview

Struktur routing telah direorganisasi untuk memisahkan area berdasarkan role dan fungsi:

```
/                    → Landing Page (Public)
/administrasi        → Receptionist Area (Staff Operations)
/management          → Admin/Management Area (Business Intelligence)
```

---

## 🏠 Public Routes (Landing Page)

| URL         | Route Name | Description   |
| ----------- | ---------- | ------------- |
| `/`         | `home`     | Homepage      |
| `/about`    | `about`    | About page    |
| `/services` | `services` | Services page |
| `/contact`  | `contact`  | Contact page  |

**Controller:** `LandingPageController`  
**Views:** `resources/views/LandingPage/`

---

## 👥 Receptionist Area - `/administrasi`

### Pasien Management

| URL                                       | Route Name                         | Method    | Description           |
| ----------------------------------------- | ---------------------------------- | --------- | --------------------- |
| `/administrasi/pasien`                    | `administrasi.pasien.index`        | GET       | List all patients     |
| `/administrasi/pasien/create`             | `administrasi.pasien.create`       | GET       | Create patient form   |
| `/administrasi/pasien`                    | `administrasi.pasien.store`        | POST      | Store new patient     |
| `/administrasi/pasien/{id}`               | `administrasi.pasien.show`         | GET       | Show patient detail   |
| `/administrasi/pasien/{id}/edit`          | `administrasi.pasien.edit`         | GET       | Edit patient form     |
| `/administrasi/pasien/{id}`               | `administrasi.pasien.update`       | PUT/PATCH | Update patient        |
| `/administrasi/pasien/{id}`               | `administrasi.pasien.destroy`      | DELETE    | Delete patient        |
| `/administrasi/pasien/{id}/print-history` | `administrasi.pasien.printHistory` | POST      | Print patient history |

### Obat Management

| URL                            | Route Name                  | Method    | Description          |
| ------------------------------ | --------------------------- | --------- | -------------------- |
| `/administrasi/obat`           | `administrasi.obat.index`   | GET       | List all medicines   |
| `/administrasi/obat/create`    | `administrasi.obat.create`  | GET       | Create medicine form |
| `/administrasi/obat`           | `administrasi.obat.store`   | POST      | Store new medicine   |
| `/administrasi/obat/{id}`      | `administrasi.obat.show`    | GET       | Show medicine detail |
| `/administrasi/obat/{id}/edit` | `administrasi.obat.edit`    | GET       | Edit medicine form   |
| `/administrasi/obat/{id}`      | `administrasi.obat.update`  | PUT/PATCH | Update medicine      |
| `/administrasi/obat/{id}`      | `administrasi.obat.destroy` | DELETE    | Delete medicine      |

### Pemeriksaan Management

| URL                                    | Route Name                         | Method    | Description             |
| -------------------------------------- | ---------------------------------- | --------- | ----------------------- |
| `/administrasi/pemeriksaan`            | `administrasi.pemeriksaan.index`   | GET       | List all examinations   |
| `/administrasi/pemeriksaan/create`     | `administrasi.pemeriksaan.create`  | GET       | Create examination form |
| `/administrasi/pemeriksaan`            | `administrasi.pemeriksaan.store`   | POST      | Store new examination   |
| `/administrasi/pemeriksaan/{id}`       | `administrasi.pemeriksaan.show`    | GET       | Show examination detail |
| `/administrasi/pemeriksaan/{id}/edit`  | `administrasi.pemeriksaan.edit`    | GET       | Edit examination form   |
| `/administrasi/pemeriksaan/{id}`       | `administrasi.pemeriksaan.update`  | PUT/PATCH | Update examination      |
| `/administrasi/pemeriksaan/{id}`       | `administrasi.pemeriksaan.destroy` | DELETE    | Delete examination      |
| `/administrasi/pemeriksaan/{id}/print` | `administrasi.pemeriksaan.print`   | GET       | Print examination       |

### AJAX/API Routes

| URL                                | Route Name                        | Method | Description                    |
| ---------------------------------- | --------------------------------- | ------ | ------------------------------ |
| `/administrasi/ajax/pasien-search` | `administrasi.ajax.pasien-search` | GET    | Search patients (autocomplete) |

**Controllers:**

- `PasienController`
- `ObatController`
- `PemeriksaanController`

**Views:** `resources/views/Receptionist/`

---

## 📊 Management Area - `/management`

### Dashboard & Analytics

| URL                     | Route Name                   | Description                   |
| ----------------------- | ---------------------------- | ----------------------------- |
| `/management`           | `management.dashboard`       | Main dashboard (redirect)     |
| `/management/dashboard` | `management.dashboard.index` | Dashboard with KPIs           |
| `/management/analytics` | `management.analytics`       | Business analytics & insights |

**Controllers:**

- `DashboardController` → For operational dashboard
- `AnalyticsController` → For business analytics

**Views:** `resources/views/Admin/`

**Features:**

- ✅ KPI Cards (Growth, Retention, Revenue, Churn Risk)
- ✅ Revenue Trend & Forecasting
- ✅ Patient Behavior Analysis
- ✅ Peak Hours/Days Analysis
- ✅ Top Diagnoses by Revenue
- ✅ Churn Risk Patients (High-Value)
- ✅ Staff Productivity Metrics
- ✅ Key Insights & Recommendations

---

## 🔄 Backward Compatibility

Untuk menjaga kompatibilitas dengan link lama, redirect otomatis tersedia:

```php
/dashboard  → /management/dashboard
/analytics  → /management/analytics
```

⚠️ **Note:** Redirect ini bersifat sementara. Update semua link ke route names yang baru.

---

## 🎯 Best Practices - Using Route Names

### ❌ JANGAN Hardcode URL:

```blade
<a href="/administrasi/pasien">Data Pasien</a>
<a href="/management/dashboard">Dashboard</a>
```

### ✅ GUNAKAN Route Names:

```blade
<a href="{{ route('administrasi.pasien.index') }}">Data Pasien</a>
<a href="{{ route('management.dashboard') }}">Dashboard</a>
```

### ✅ Dengan Parameters:

```blade
<a href="{{ route('administrasi.pasien.show', $pasien->id) }}">Detail</a>
<a href="{{ route('administrasi.pemeriksaan.edit', $pemeriksaan->id) }}">Edit</a>
```

### ✅ Redirect di Controller:

```php
// Correct
return redirect()->route('administrasi.pasien.index');
return redirect()->route('management.dashboard');

// Incorrect
return redirect('/administrasi/pasien');
```

---

## 🔧 Configuration Updates

### AdminLTE Menu Config (`config/adminlte.php`)

Menu sudah diupdate menggunakan `route` instead of `url`:

```php
[
    'text' => 'Dashboard',
    'route' => 'management.dashboard',  // ✅ Using route name
    'icon' => 'fas fa-tachometer-alt',
],
[
    'text' => 'Data Pasien',
    'route' => 'administrasi.pasien.index',  // ✅ Using route name
    'icon' => 'fas fa-user-injured',
]
```

---

## 📝 Migration Checklist

Untuk migrasi dari struktur lama ke baru:

### 1. ✅ Update Routes

- [x] Create route groups dengan prefix
- [x] Update route names
- [x] Add backward compatibility redirects

### 2. ✅ Update Controllers

- [x] Create `LandingPageController`
- [x] Controllers tetap sama (no changes needed)

### 3. ✅ Update Config

- [x] Update `config/adminlte.php` menu

### 4. ⚠️ Update Views (TODO)

- [ ] Search & replace hardcoded URLs di views
- [ ] Update form actions ke route names
- [ ] Update navigation links

### 5. 🔮 Future Enhancements

- [ ] Add authentication middleware
- [ ] Role-based access control (RBAC)
- [ ] Dynamic menu based on user role
- [ ] API routes untuk mobile app
- [ ] Rate limiting untuk public routes

---

## 🚀 Testing Routes

### Check All Routes:

```bash
php artisan route:list
```

### Filter by Prefix:

```bash
php artisan route:list --path=administrasi
php artisan route:list --path=management
```

### Clear Route Cache:

```bash
php artisan route:clear
php artisan route:cache
```

---

## 🎨 UI/UX Improvements

### Breadcrumbs:

```blade
{{-- Administrasi Area --}}
Home > Administrasi > Pasien > Create

{{-- Management Area --}}
Home > Management > Analytics
```

### Role-Based Navigation:

```php
// Receptionist sees:
- Data Pasien
- Data Obat
- Pemeriksaan

// Admin/Owner sees:
- Dashboard
- Analytics
- Reports (future)
```

---

## 📚 Related Files

```
app/Http/Controllers/
├── LandingPageController.php    (NEW)
├── PasienController.php
├── ObatController.php
├── PemeriksaanController.php
├── DashboardController.php
└── AnalyticsController.php

routes/
└── web.php                       (UPDATED)

config/
└── adminlte.php                  (UPDATED)

resources/views/
├── LandingPage/                  (Public)
├── Receptionist/                 (Administrasi)
└── Admin/                        (Management)
```

---

## 🆘 Troubleshooting

### Issue: Route not found

```bash
# Clear all caches
php artisan optimize:clear

# Or individually:
php artisan route:clear
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Issue: Menu tidak muncul

Check `config/adminlte.php` menggunakan `route` bukan `url`

### Issue: 404 pada route lama

Check backward compatibility redirects di `routes/web.php`

---

## 📞 Support

Jika ada pertanyaan atau issue:

1. Check route list: `php artisan route:list`
2. Check error logs: `storage/logs/laravel.log`
3. Clear cache: `php artisan optimize:clear`

---

**Created:** February 6, 2026  
**Version:** 1.0  
**Status:** ✅ Production Ready
