{{--
    CONTOH FORM: Data Ibu Hamil (Pregnancy Records)
    File: resources/views/pregnancy/form-example.blade.php
    
    Form ini digunakan untuk:
    1. AWAL KUNJUNGAN: Isi usia kehamilan, tekanan darah, berat badan, LILA
    2. SETELAH PEMERIKSAAN: Update tinggi fundus
--}}

@extends('adminlte::page')

@section('title', 'Form Kunjungan Ibu Hamil')

@section('content_header')
    <h1>{{ isset($visit) ? 'Edit' : 'Tambah' }} Data Kunjungan Ibu Hamil</h1>
@stop

@section('content')
<form action="{{ isset($visit) ? route('pregnancy.update', $visit->id) : route('pregnancy.store') }}" 
      method="POST">
    @csrf
    @if(isset($visit))
        @method('PUT')
    @endif

    <div class="row">
        {{-- Kolom Kiri --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info">
                    <h3 class="card-title">
                        <i class="fas fa-user-pregnant"></i> Data Pasien
                    </h3>
                </div>
                <div class="card-body">
                    {{-- Pilih Pasien --}}
                    <div class="form-group">
                        <label for="patient_id">Pilih Pasien <span class="text-danger">*</span></label>
                        <select name="patient_id" id="patient_id" class="form-control select2" required>
                            <option value="">-- Pilih Pasien --</option>
                            @foreach($pasiens as $pasien)
                                <option value="{{ $pasien->id }}">
                                    {{ $pasien->nama }} - {{ $pasien->tanggal_lahir->format('d/m/Y') }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Pilih pasien ibu hamil</small>
                    </div>

                    {{-- Waktu Datang --}}
                    <div class="form-group">
                        <label for="waktu_datang">Waktu Datang <span class="text-danger">*</span></label>
                        <input type="datetime-local" 
                               name="waktu_datang" 
                               id="waktu_datang" 
                               class="form-control"
                               value="{{ old('waktu_datang', now()->format('Y-m-d\TH:i')) }}"
                               required>
                    </div>

                    {{-- Catatan Singkat --}}
                    <div class="form-group">
                        <label for="catatan_singkat">Catatan Singkat</label>
                        <textarea name="catatan_singkat" 
                                  id="catatan_singkat" 
                                  class="form-control" 
                                  rows="2"
                                  placeholder="Contoh: Pemeriksaan rutin trimester 2">{{ old('catatan_singkat') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success">
                    <h3 class="card-title">
                        <i class="fas fa-heartbeat"></i> Data Kehamilan
                    </h3>
                </div>
                <div class="card-body">
                    {{-- USIA KEHAMILAN --}}
                    <div class="form-group">
                        <label for="usia_kehamilan">
                            Usia Kehamilan <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" 
                                   name="usia_kehamilan" 
                                   id="usia_kehamilan" 
                                   class="form-control"
                                   min="1" 
                                   max="42"
                                   placeholder="Contoh: 28"
                                   value="{{ old('usia_kehamilan') }}"
                                   required>
                            <div class="input-group-append">
                                <span class="input-group-text">minggu</span>
                            </div>
                        </div>
                        <small class="text-muted">
                            <span id="trimester-display"></span>
                            <span id="estimasi-lahir"></span>
                        </small>
                    </div>

                    {{-- TEKANAN DARAH --}}
                    <div class="form-group">
                        <label for="tekanan_darah">
                            Tekanan Darah <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="tekanan_darah" 
                               id="tekanan_darah" 
                               class="form-control"
                               placeholder="Contoh: 120/80"
                               pattern="\d{2,3}/\d{2,3}"
                               value="{{ old('tekanan_darah') }}"
                               required>
                        <small class="text-muted">Format: sistol/diastol (contoh: 120/80)</small>
                    </div>

                    {{-- BERAT BADAN --}}
                    <div class="form-group">
                        <label for="berat_badan">
                            Berat Badan <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" 
                                   name="berat_badan" 
                                   id="berat_badan" 
                                   class="form-control"
                                   step="0.1"
                                   min="30"
                                   max="150"
                                   placeholder="Contoh: 65.5"
                                   value="{{ old('berat_badan') }}"
                                   required>
                            <div class="input-group-append">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                    </div>

                    {{-- LILA (Lingkar Lengan Atas) --}}
                    <div class="form-group">
                        <label for="lila">
                            LILA (Lingkar Lengan Atas) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" 
                                   name="lila" 
                                   id="lila" 
                                   class="form-control"
                                   step="0.1"
                                   min="15"
                                   max="50"
                                   placeholder="Contoh: 25.5"
                                   value="{{ old('lila') }}"
                                   required>
                            <div class="input-group-append">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                        <small id="lila-status" class="form-text"></small>
                    </div>

                    {{-- INFO BOX: LILA --}}
                    <div class="alert alert-info" style="font-size: 12px;">
                        <strong><i class="fas fa-info-circle"></i> Standar LILA:</strong><br>
                        • Normal: ≥ 23.5 cm<br>
                        • KEK (Kurang Energi Kronis): < 23.5 cm
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Keluhan dan Tindakan --}}
    <div class="card">
        <div class="card-header bg-warning">
            <h3 class="card-title">
                <i class="fas fa-notes-medical"></i> Pemeriksaan & Tindakan
            </h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    {{-- Keluhan Utama --}}
                    <div class="form-group">
                        <label for="keluhan_utama">Keluhan Utama</label>
                        <textarea name="keluhan_utama" 
                                  id="keluhan_utama" 
                                  class="form-control" 
                                  rows="4"
                                  placeholder="Contoh: Mual, muntah, pusing ringan">{{ old('keluhan_utama') }}</textarea>
                        <small class="text-muted">Kosongkan jika tidak ada keluhan</small>
                    </div>
                </div>
                <div class="col-md-6">
                    {{-- Tindakan & Saran --}}
                    <div class="form-group">
                        <label for="tindakan_saran">
                            Tindakan & Saran <span class="text-danger">*</span>
                        </label>
                        <textarea name="tindakan_saran" 
                                  id="tindakan_saran" 
                                  class="form-control" 
                                  rows="4"
                                  placeholder="Contoh: Istirahat cukup, konsumsi makanan bergizi, minum tablet Fe"
                                  required>{{ old('tindakan_saran') }}</textarea>
                    </div>
                </div>
            </div>

            <hr>

            {{-- TINGGI FUNDUS (Optional - bisa diisi nanti) --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tinggi_fundus">
                            Tinggi Fundus (TFU)
                            <span class="badge badge-secondary">Optional</span>
                        </label>
                        <div class="input-group">
                            <input type="number" 
                                   name="tinggi_fundus" 
                                   id="tinggi_fundus" 
                                   class="form-control"
                                   step="0.1"
                                   min="10"
                                   max="50"
                                   placeholder="Contoh: 28.5"
                                   value="{{ old('tinggi_fundus') }}">
                            <div class="input-group-append">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Bisa diisi setelah pemeriksaan selesai
                        </small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-secondary" style="font-size: 12px;">
                        <strong>Estimasi TFU Normal:</strong><br>
                        TFU (cm) ≈ Usia Kehamilan (minggu) ± 2 cm<br>
                        <em>Contoh: 28 minggu → TFU sekitar 26-30 cm</em>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="card">
        <div class="card-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan Data
            </button>
            <a href="{{ route('pregnancy.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </div>
</form>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: '-- Pilih Pasien --',
        allowClear: true
    });

    // Auto calculate trimester dan estimasi lahir
    $('#usia_kehamilan').on('input', function() {
        let usia = parseInt($(this).val());
        
        if (isNaN(usia) || usia < 1 || usia > 42) {
            $('#trimester-display').text('');
            $('#estimasi-lahir').text('');
            return;
        }

        // Hitung trimester
        let trimester;
        if (usia <= 13) {
            trimester = 1;
        } else if (usia <= 26) {
            trimester = 2;
        } else {
            trimester = 3;
        }

        // Hitung estimasi lahir
        let sisaMinggu = 40 - usia;
        let estimasiLahir = new Date();
        estimasiLahir.setDate(estimasiLahir.getDate() + (sisaMinggu * 7));

        $('#trimester-display').html(
            '<i class="fas fa-calendar-alt text-info"></i> Trimester ' + trimester
        );
        $('#estimasi-lahir').html(
            ' | <i class="fas fa-baby text-success"></i> Estimasi lahir: ' + 
            estimasiLahir.toLocaleDateString('id-ID', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            }) + 
            ' (' + sisaMinggu + ' minggu lagi)'
        );
    });

    // Check LILA status
    $('#lila').on('input', function() {
        let lila = parseFloat($(this).val());
        
        if (isNaN(lila)) {
            $('#lila-status').text('');
            return;
        }

        if (lila < 23.5) {
            $('#lila-status').html(
                '<span class="text-danger">' +
                '<i class="fas fa-exclamation-triangle"></i> ' +
                '<strong>Perhatian!</strong> LILA < 23.5 cm menunjukkan risiko KEK (Kurang Energi Kronis)' +
                '</span>'
            );
        } else {
            $('#lila-status').html(
                '<span class="text-success">' +
                '<i class="fas fa-check-circle"></i> ' +
                'LILA Normal (≥ 23.5 cm)' +
                '</span>'
            );
        }
    });

    // Trigger untuk inisialisasi jika edit mode
    $('#usia_kehamilan').trigger('input');
    $('#lila').trigger('input');
});
</script>
@stop

@section('css')
<style>
.input-group-text {
    min-width: 60px;
}
.card-header {
    font-weight: bold;
}
</style>
@stop
