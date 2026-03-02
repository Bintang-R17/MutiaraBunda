# 📋 Field Data Ibu Hamil (Pregnancy Records)

## 🎯 Field yang Tersedia

### **1. Data Awal Kunjungan (Wajib Diisi)**

| Field            | Type         | Required | Keterangan                         |
| ---------------- | ------------ | -------- | ---------------------------------- |
| `usia_kehamilan` | Integer      | ✅ Yes   | Usia kehamilan dalam minggu (1-42) |
| `tekanan_darah`  | String       | ✅ Yes   | Format: "120/80" (sistol/diastol)  |
| `berat_badan`    | Decimal(5,2) | ✅ Yes   | Berat badan ibu dalam kg           |
| `lila`           | Decimal(4,1) | ✅ Yes   | Lingkar Lengan Atas dalam cm       |
| `keluhan_utama`  | Text         | ❌ No    | Keluhan yang dirasakan ibu         |
| `tindakan_saran` | Text         | ✅ Yes   | Tindakan dan saran untuk ibu       |

### **2. Data Setelah Pemeriksaan (Optional)**

| Field           | Type         | Required | Keterangan                         |
| --------------- | ------------ | -------- | ---------------------------------- |
| `tinggi_fundus` | Decimal(5,2) | ❌ No    | Tinggi fundus uteri (TFU) dalam cm |

---

## 🧮 Field Computed (Auto-Calculate)

### **Trimester**

Tidak disimpan di database, dihitung otomatis dari `usia_kehamilan`:

- **Trimester 1:** Usia kehamilan 1-13 minggu
- **Trimester 2:** Usia kehamilan 14-26 minggu
- **Trimester 3:** Usia kehamilan 27-42 minggu

**Accessor di Model:**

```php
$pregnancyRecord->trimester // Output: 1, 2, atau 3
$pregnancyRecord->trimester_text // Output: "Trimester 1", dst
```

### **Status Gizi (dari LILA)**

**Standar LILA untuk Ibu Hamil:**

- **Normal:** LILA ≥ 23.5 cm
- **KEK (Kurang Energi Kronis):** LILA < 23.5 cm

**Accessor di Model:**

```php
$pregnancyRecord->status_gizi // Output: "Normal" atau "KEK"
$pregnancyRecord->isKEK() // Output: true/false
```

### **Estimasi Lahir**

Dihitung dari usia kehamilan saat ini (assumsi kehamilan normal = 40 minggu):

```php
$pregnancyRecord->estimasi_lahir // Output: Carbon date
```

---

## 📝 Contoh Validasi di Controller

```php
public function store(Request $request)
{
    $validated = $request->validate([
        // Visit data
        'patient_id' => 'required|exists:pasien,id',
        'waktu_datang' => 'required|date',
        'catatan_singkat' => 'nullable|string|max:500',

        // Pregnancy data (WAJIB)
        'usia_kehamilan' => 'required|integer|min:1|max:42',
        'tekanan_darah' => 'required|string|regex:/^\d{2,3}\/\d{2,3}$/',
        'berat_badan' => 'required|numeric|min:30|max:150',
        'lila' => 'required|numeric|min:15|max:50',
        'tindakan_saran' => 'required|string',

        // Optional
        'keluhan_utama' => 'nullable|string',
        'tinggi_fundus' => 'nullable|numeric|min:10|max:50',
    ]);

    // Buat visit
    $visit = Visit::create([
        'patient_id' => $validated['patient_id'],
        'bidan_id' => auth()->id(),
        'jenis_kunjungan' => 'hamil',
        'waktu_datang' => $validated['waktu_datang'],
        'catatan_singkat' => $validated['catatan_singkat'],
        'status' => 'completed',
    ]);

    // Buat pregnancy record
    PregnancyRecord::create([
        'visit_id' => $visit->id,
        'usia_kehamilan' => $validated['usia_kehamilan'],
        'tekanan_darah' => $validated['tekanan_darah'],
        'berat_badan' => $validated['berat_badan'],
        'lila' => $validated['lila'],
        'tinggi_fundus' => $validated['tinggi_fundus'] ?? null,
        'keluhan_utama' => $validated['keluhan_utama'],
        'tindakan_saran' => $validated['tindakan_saran'],
    ]);

    return redirect()->route('pregnancy.index')
        ->with('success', 'Data kunjungan ibu hamil berhasil disimpan');
}
```

---

## 🔄 Update Tinggi Fundus (Setelah Pemeriksaan)

```php
public function updateTinggiFundus(Request $request, $visitId)
{
    $validated = $request->validate([
        'tinggi_fundus' => 'required|numeric|min:10|max:50',
    ]);

    $visit = Visit::findOrFail($visitId);
    $pregnancyRecord = $visit->pregnancyRecord;

    $pregnancyRecord->update([
        'tinggi_fundus' => $validated['tinggi_fundus'],
    ]);

    return back()->with('success', 'Tinggi fundus berhasil diperbarui');
}
```

---

## 📊 Menampilkan Data di View

```blade
{{-- Card Info Kehamilan --}}
<div class="card">
    <div class="card-header bg-success">
        <h3 class="card-title">Data Kehamilan</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">Usia Kehamilan</th>
                <td>{{ $pregnancyRecord->usia_kehamilan }} minggu</td>
            </tr>
            <tr>
                <th>Trimester</th>
                <td>
                    <span class="badge badge-info">
                        {{ $pregnancyRecord->trimester_text }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Tekanan Darah</th>
                <td>{{ $pregnancyRecord->tekanan_darah }} mmHg</td>
            </tr>
            <tr>
                <th>Berat Badan</th>
                <td>{{ $pregnancyRecord->berat_badan }} kg</td>
            </tr>
            <tr>
                <th>LILA</th>
                <td>
                    {{ $pregnancyRecord->lila }} cm
                    @if($pregnancyRecord->isKEK())
                        <span class="badge badge-danger">
                            <i class="fas fa-exclamation-triangle"></i> KEK
                        </span>
                    @else
                        <span class="badge badge-success">Normal</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Status Gizi</th>
                <td>
                    <strong class="{{ $pregnancyRecord->isKEK() ? 'text-danger' : 'text-success' }}">
                        {{ $pregnancyRecord->status_gizi }}
                    </strong>
                </td>
            </tr>
            <tr>
                <th>Tinggi Fundus</th>
                <td>
                    @if($pregnancyRecord->tinggi_fundus)
                        {{ $pregnancyRecord->tinggi_fundus }} cm
                    @else
                        <span class="text-muted">Belum diukur</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Estimasi Lahir</th>
                <td>
                    <i class="fas fa-baby text-success"></i>
                    {{ $pregnancyRecord->estimasi_lahir->format('d F Y') }}
                </td>
            </tr>
        </table>
    </div>
</div>
```

---

## 📌 Catatan Penting

### **LILA (Lingkar Lengan Atas)**

- Standar WHO untuk deteksi Kurang Energi Kronis (KEK) pada ibu hamil
- Pengukuran dilakukan di pertengahan lengan atas (antara bahu dan siku)
- Threshold: **23.5 cm**
    - < 23.5 cm = **Berisiko KEK** → Perlu perhatian khusus, rujuk ke ahli gizi
    - ≥ 23.5 cm = **Normal**

### **Tinggi Fundus (TFU)**

- Estimasi normal: TFU (cm) ≈ Usia Kehamilan (minggu) ± 2 cm
    - Contoh: Usia kehamilan 28 minggu → TFU sekitar 26-30 cm
- Diukur dari simfisis pubis ke puncak fundus uteri
- Bisa diisi di form awal atau di-update setelah pemeriksaan lengkap

### **Workflow Form**

1. **Saat pasien datang:** Isi semua field WAJIB (usia kehamilan, tekanan darah, BB, LILA)
2. **Setelah pemeriksaan:** Update tinggi fundus jika perlu
3. **Optional:** Tambah pemeriksaan medis lengkap di `tambah_data` jika ada keluhan serius

---

**File Terkait:**

- Migration: `2026_02_17_050000_add_lila_to_pregnancy_records.php`
- Model: `app/Models/PregnancyRecord.php`
- Contoh Form: `resources/views/pregnancy/form-example.blade.php`

**Last Updated:** 17 Februari 2026
