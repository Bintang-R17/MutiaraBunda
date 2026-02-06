@extends('adminlte::page')

@section('title', 'Tambah Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Tambah Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Form input data pemeriksaan pasien</p>
    </div>
    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-outline-secondary btn-sm">
        <x-heroicon name="arrow-left" class="w-4 h-4 inline-block" /> Kembali
    </a>
</div>
@stop

@section('content')

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- ERROR MESSAGE --}}
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- VALIDATION ERRORS --}}
@if($errors->any())
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="clipboard-document-list" class="w-5 h-5 inline-block text-gray-400" /> Form Pemeriksaan Pasien
        </h3>
    </div>

    <form action="{{ route('administrasi.pemeriksaan.store') }}" method="POST">
        @csrf

        <div class="card-body">

            {{-- PASIEN --}}
            <div class="form-group">
                <label for="id_pasien">
                    Pilih Pasien <span class="text-danger">*</span>
                </label>
                <select id="id_pasien"
                        name="id_pasien"
                        class="form-control select2"
                        required>
                </select>
            </div>

            {{-- JENIS KUNJUNGAN --}}
            <div class="form-group">
                <label for="jenis_kunjungan">
                    Jenis Kunjungan <span class="text-danger">*</span>
                </label>
                <select id="jenis_kunjungan"
                        name="jenis_kunjungan"
                        class="form-control"
                        required>
                    <option value="">-- Pilih Jenis Kunjungan --</option>
                    <option value="umum">Konsultasi Umum</option>
                    <option value="hamil">Ibu Hamil (ANC)</option>
                    <option value="anak">Tumbuh Kembang Anak</option>
                    <option value="imunisasi">Imunisasi</option>
                </select>
                <small class="form-text text-muted">Form akan berubah sesuai jenis kunjungan yang dipilih</small>
            </div>

            {{-- KELUHAN --}}
            <div class="form-group">
                <label for="diagnosa">Keluhan</label>
                <input type="text"
                       name="diagnosa"
                       id="diagnosa"
                       class="form-control"
                       placeholder="Masukkan keluhan pasien"
                       required>
            </div>

            <div class="row">
                {{-- TENSI --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tensi">Tensi</label>
                        <input type="text"
                               name="tensi"
                               id="tensi"
                               class="form-control"
                               placeholder="Contoh: 120/80">
                    </div>
                </div>

                {{-- SUHU --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="suhu">Suhu (°C)</label>
                        <input type="number"
                               name="suhu"
                               id="suhu"
                               class="form-control"
                               step="0.1"
                               placeholder="Contoh: 36.5">
                    </div>
                </div>

                {{-- PEMERIKSA --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="nama_pemeriksa">Nama Pemeriksa</label>
                        <input type="text"
                               name="nama_pemeriksa"
                               id="nama_pemeriksa"
                               class="form-control"
                               required>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- TINGGI BADAN --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tinggi_badan">Tinggi Badan (cm)</label>
                        <input type="number"
                               name="tinggi_badan"
                               id="tinggi_badan"
                               class="form-control"
                               step="0.1"
                               placeholder="Contoh: 165">
                    </div>
                </div>

                {{-- BERAT BADAN --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="berat_badan">Berat Badan (kg)</label>
                        <input type="number"
                               name="berat_badan"
                               id="berat_badan"
                               class="form-control"
                               step="0.1"
                               placeholder="Contoh: 60">
                    </div>
                </div>
            </div>

            {{-- SECTION IBU HAMIL --}}
            <div id="section-hamil" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3 text-danger">
                    <x-heroicon name="heart" class="w-5 h-5 inline-block" /> Data Kehamilan
                </h5>
                
                <div class="alert alert-info">
                    <strong>Info:</strong> Tensi & Berat Badan sudah terisi di atas. Tambahkan data khusus kehamilan di bawah.
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="usia_kehamilan">Usia Kehamilan (minggu) <span class="text-danger">*</span></label>
                            <input type="number" name="usia_kehamilan" id="usia_kehamilan" 
                                   class="form-control" min="1" max="42" placeholder="1-42">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tinggi_fundus">Tinggi Fundus (cm)</label>
                            <input type="number" name="tinggi_fundus" id="tinggi_fundus" 
                                   class="form-control" step="0.1" placeholder="Opsional">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keluhan_hamil">Keluhan Ibu Hamil</label>
                    <textarea name="keluhan_hamil" id="keluhan_hamil" class="form-control" rows="2" 
                              placeholder="Keluhan khusus kehamilan (mual, pusing, dll)"></textarea>
                </div>

                <div class="form-group">
                    <label for="tindakan_saran_hamil">Tindakan & Saran <span class="text-danger">*</span></label>
                    <textarea name="tindakan_saran_hamil" id="tindakan_saran_hamil" class="form-control" rows="3" 
                              placeholder="Saran untuk ibu hamil"></textarea>
                </div>
            </div>

            {{-- SECTION ANAK --}}
            <div id="section-anak" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3 text-primary">
                    <x-heroicon name="user" class="w-5 h-5 inline-block" /> Data Tumbuh Kembang Anak
                </h5>
                
                <div class="alert alert-info">
                    <strong>Info:</strong> Suhu, Berat & Tinggi Badan sudah terisi di atas. Tambahkan data khusus anak di bawah.
                </div>

                <div class="form-group">
                    <label for="keluhan_anak">Keluhan Anak</label>
                    <textarea name="keluhan_anak" id="keluhan_anak" class="form-control" rows="2" 
                              placeholder="Keluhan yang dialami anak"></textarea>
                </div>

                <div class="form-group">
                    <label for="tindakan_edukasi">Tindakan & Edukasi <span class="text-danger">*</span></label>
                    <textarea name="tindakan_edukasi" id="tindakan_edukasi" class="form-control" rows="3" 
                              placeholder="Tindakan yang dilakukan dan edukasi untuk orang tua"></textarea>
                </div>
            </div>

            {{-- SECTION IMUNISASI --}}
            <div id="section-imunisasi" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3 text-success">
                    <x-heroicon name="shield-check" class="w-5 h-5 inline-block" /> Data Imunisasi
                </h5>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jenis_imunisasi">Jenis Imunisasi <span class="text-danger">*</span></label>
                            <select name="jenis_imunisasi" id="jenis_imunisasi" class="form-control">
                                <option value="">-- Pilih Jenis --</option>
                                <option value="BCG">BCG</option>
                                <option value="Hepatitis B">Hepatitis B</option>
                                <option value="Polio">Polio</option>
                                <option value="DPT">DPT</option>
                                <option value="Campak">Campak</option>
                                <option value="MMR">MMR</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dosis_ke">Dosis Ke- <span class="text-danger">*</span></label>
                            <input type="number" name="dosis_ke" id="dosis_ke" 
                                   class="form-control" min="1" max="5" value="1">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="lokasi_suntik">Lokasi Suntik</label>
                    <input type="text" name="lokasi_suntik" id="lokasi_suntik" 
                           class="form-control" placeholder="Contoh: Lengan kiri, Paha kanan">
                </div>

                <div class="form-group">
                    <label for="catatan_reaksi">Catatan & Reaksi</label>
                    <textarea name="catatan_reaksi" id="catatan_reaksi" class="form-control" rows="3" 
                              placeholder="Catat reaksi alergi atau efek samping jika ada"></textarea>
                </div>
            </div>

        </div>

        <div class="card-footer" style="background-color: #f9fafb;">
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    <x-heroicon name="check" class="w-4 h-4 inline-block" /> Simpan Pemeriksaan
                </button>
            </div>
        </div>

    </form>
</div>

@stop

@push('css')
<style>
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    
    /* Color System */
    .text-gray-900 { color: #111827 !important; }
    .text-gray-400 { color: #9ca3af !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid #e5e7eb !important; }
    
    /* Typography */
    .font-weight-semibold { font-weight: 600; }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
<style>
    .select2-container {
        width: 100% !important;
    }
    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 5px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 28px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // ============================================
    // DYNAMIC FORM: Show/Hide sections based on jenis_kunjungan
    // ============================================
    $('#jenis_kunjungan').on('change', function() {
        const jenis = $(this).val();
        
        console.log('Jenis kunjungan dipilih:', jenis); // Debug
        
        // Hide all dynamic sections
        $('.dynamic-section').hide();
        
        // Remove required from all dynamic fields
        $('.dynamic-section input, .dynamic-section textarea, .dynamic-section select').prop('required', false);
        
        // Show specific section and set required fields
        if (jenis === 'hamil') {
            $('#section-hamil').show();
            $('#usia_kehamilan, #tindakan_saran_hamil').prop('required', true);
        } else if (jenis === 'anak') {
            $('#section-anak').show();
            $('#tindakan_edukasi').prop('required', true);
        } else if (jenis === 'imunisasi') {
            $('#section-imunisasi').show();
            $('#jenis_imunisasi, #dosis_ke').prop('required', true);
        }
    });

    // ============================================
    // SELECT2: Patient search
    // ============================================
    $('#id_pasien').select2({
        placeholder: 'Ketik untuk mencari nama pasien...',
        allowClear: true,
        width: '100%',
        ajax: {
            url: '{{ route('administrasi.ajax.pasien-search') }}',
            dataType: 'json',
            delay: 300,
            data: function (params) {
                return {
                    term: params.term || ''
                };
            },
            processResults: function (data) {
                if (!data || data.length === 0) {
                    return {
                        results: [{
                            id: '',
                            text: 'Tidak ada data pasien'
                        }]
                    };
                }
                return {
                    results: $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.nama + ' — ' + item.alamat
                        }
                    })
                };
            },
            cache: true
        },
        minimumInputLength: 1,
        language: {
            inputTooShort: function() {
                return "Ketik minimal 1 karakter untuk mencari";
            },
            searching: function() {
                return "Mencari...";
            },
            noResults: function() {
                return "Tidak ada hasil";
            }
        }
    });
});
</script>
@endpush
