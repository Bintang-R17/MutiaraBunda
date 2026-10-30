@extends('adminlte::page')

@section('title', 'Registrasi Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Registrasi Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Input data umum pasien sebelum dilengkapi pada tahap medis</p>
    </div>
    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-sm border-0 btn-tonal-neutral">
        <i class="fas fa-arrow-left"></i> Kembali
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
            <x-heroicon type="bold" name="clipboard-document-list" class="w-5 h-5 inline-block text-gray-400" /> Form Pemeriksaan Pasien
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
                    <option value="anak">Pemeriksaan Anak</option>
                    <option value="imunisasi" id="option-imunisasi" disabled>Imunisasi (usia maksimal 5 tahun)</option>
                    <option value="kb">Keluarga Berencana (KB)</option>
                </select>
                <small class="form-text text-muted" id="imunisasi-hint">Pilih pasien dengan tanggal lahir terisi untuk mengaktifkan layanan imunisasi.</small>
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
                        <input type="text"
                               name="suhu"
                               id="suhu"
                               class="form-control"
                               placeholder="Contoh: 36.5 atau -">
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
                        <input type="text"
                               name="tinggi_badan"
                               id="tinggi_badan"
                               class="form-control"
                               placeholder="Contoh: 165 atau -">
                    </div>
                </div>

                {{-- BERAT BADAN --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="berat_badan">Berat Badan (kg)</label>
                        <input type="text"
                               name="berat_badan"
                               id="berat_badan"
                               class="form-control"
                               placeholder="Contoh: 60 atau -">
                    </div>
                </div>
            </div>

            {{-- SECTION IBU HAMIL --}}
            <div id="section-hamil" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3" style="color: var(--mb-primary);">
                    <x-heroicon type="bold" name="heart" class="w-5 h-5 inline-block" /> Skrining Awal Kehamilan (ANC)
                </h5>
                
                <div class="row">
                    {{-- GPA --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Riwayat Kehamilan (GPA)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text font-weight-bold">G</span>
                                </div>
                                <input type="number" name="g_preg" class="form-control px-1 text-center" min="0" placeholder="0">
                                <div class="input-group-prepend input-group-append">
                                    <span class="input-group-text font-weight-bold border-left-0 border-right-0">P</span>
                                </div>
                                <input type="number" name="p_preg" class="form-control px-1 text-center" min="0" placeholder="0">
                                <div class="input-group-prepend input-group-append">
                                    <span class="input-group-text font-weight-bold border-left-0 border-right-0">A</span>
                                </div>
                                <input type="number" name="a_preg" class="form-control px-1 text-center" min="0" placeholder="0">
                            </div>
                        </div>
                    </div>

                    {{-- HPHT --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="hpht">HPHT</label>
                            <input type="date"
                                   name="hpht"
                                   id="hpht"
                                   class="form-control">
                            <small class="text-muted">Hari Pertama Haid Terakhir</small>
                        </div>
                    </div>

                    {{-- HPL --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="hpl">HPL (Opsional)</label>
                            <input type="date"
                                   name="hpl"
                                   id="hpl"
                                   class="form-control">
                            <small class="text-muted">Diisi jika berbeda dr HPHT</small>
                        </div>
                    </div>

                    {{-- LILA --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="lila">LILA (cm)</label>
                            <input type="text"
                                   name="lila"
                                   id="lila"
                                   class="form-control"
                                   placeholder="Contoh: 24.5">
                            <small class="text-muted">Lingkar Lengan Atas</small>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border mt-2 mb-0" style="border-color: var(--mb-gray-300, #d1d5db) !important;">
                    <strong>Catatan:</strong> Pengukuran TFU dan DJJ dilakukan pada tahap selanjutnya di menu <strong>Lengkapi Pemeriksaan</strong>.
                </div>
            </div>

            {{-- SECTION KB --}}
            <div id="section-kb" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3 text-warning">
                    <x-heroicon type="bold" name="beaker" class="w-5 h-5 inline-block" /> Data Keluarga Berencana (KB)
                </h5>

                <div class="row">
                    {{-- METODE KB --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="metode_kb">Metode KB <span class="text-danger">*</span></label>
                            <select name="metode_kb" id="metode_kb" class="form-control">
                                <option value="">-- Pilih Metode --</option>
                                <option value="suntik">Suntik</option>
                                <option value="iud">IUD</option>
                                <option value="implan">Implan</option>
                                <option value="pil">Pil</option>
                            </select>
                        </div>
                    </div>

                    {{-- DETAIL METODE --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jenis_detail">Detail</label>
                            <select name="jenis_detail" id="jenis_detail" class="form-control">
                                <option value="">-- Pilih Detail --</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- JUMLAH ANAK LAKI --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_anak_laki">Jumlah Anak Laki-laki <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_anak_laki" id="jumlah_anak_laki"
                                class="form-control" min="0" placeholder="0">
                        </div>
                    </div>

                    {{-- JUMLAH ANAK PEREMPUAN --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="jumlah_anak_perempuan">Jumlah Anak Perempuan <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_anak_perempuan" id="jumlah_anak_perempuan"
                                class="form-control" min="0" placeholder="0">
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION IMUNISASI --}}
            <div id="section-imunisasi" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3 text-success">
                    <x-heroicon type="bold" name="shield-check" class="w-5 h-5 inline-block" /> Data Vaksin Imunisasi
                </h5>

                <div class="alert alert-light border">
                    Pilih vaksin dan dosis yang diberikan. Harga per vaksin diisi pada tahap <strong>Lengkapi Pemeriksaan</strong>.
                </div>

                <div id="vaccine-container"></div>

                <button type="button" class="btn btn-sm border-0 btn-tonal-neutral mt-2" id="add-vaccine">
                    <i class="fas fa-plus"></i> Tambah Vaksin
                </button>
            </div>

        </div>

        <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
            <div class="d-flex justify-content-end">
                <button type="submit" class="btn border-0 btn-tonal-primary">
                    <i class="fas fa-check"></i> Simpan Registrasi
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
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af) !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid var(--mb-gray-200, #e5e7eb) !important; }

    .btn-tonal-neutral,
    .btn-tonal-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        border: 0 !important;
        transition: none !important;
        box-shadow: none !important;
    }

    .btn-tonal-neutral {
        background-color: rgba(107, 114, 128, 0.12);
        color: #4b5563;
    }

    .btn-tonal-primary {
        background-color: rgba(20, 125, 115, 0.12);
        color: #147d73;
    }
    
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
    const vaccineOptions = @json($vaccineOptions ?? []);
    let vaccineIndex = 0;

    function vaccineOptionsHtml() {
        return Object.entries(vaccineOptions)
            .map(([value, label]) => `<option value="${value}">${label}</option>`)
            .join('');
    }

    function addVaccineRow() {
        const index = vaccineIndex++;
        const row = `
            <div class="vaccine-item mb-3">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Jenis Vaksin</label>
                        <select name="vaccines[${index}][jenis_imunisasi]" class="form-control vaccine-field" required>
                            <option value="">-- Pilih Vaksin --</option>
                            ${vaccineOptionsHtml()}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Dosis Ke-</label>
                        <input type="number" name="vaccines[${index}][dosis_ke]" class="form-control vaccine-field" min="1" value="1" required>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Lokasi Suntik</label>
                        <input type="text" name="vaccines[${index}][lokasi_suntik]" class="form-control" placeholder="Contoh: paha kanan">
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Catatan Reaksi</label>
                        <input type="text" name="vaccines[${index}][catatan_reaksi]" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                        <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-vaccine" title="Hapus vaksin">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('#vaccine-container').append(row);
    }

    function updateImunisasiEligibility(eligible, hasDob) {
        const option = $('#option-imunisasi');
        option.prop('disabled', !eligible);

        if (!hasDob) {
            $('#imunisasi-hint').text('Tanggal lahir pasien belum diisi. Lengkapi data pasien untuk mengaktifkan imunisasi.');
        } else if (!eligible) {
            $('#imunisasi-hint').text('Imunisasi hanya tersedia untuk pasien berusia 5 tahun atau kurang.');
        } else {
            $('#imunisasi-hint').text('Pasien memenuhi syarat imunisasi (usia maksimal 5 tahun).');
        }

        if (!eligible && $('#jenis_kunjungan').val() === 'imunisasi') {
            $('#jenis_kunjungan').val('anak').trigger('change');
        }
    }

    function hitungUmur(tanggalLahir) {
        if (!tanggalLahir) {
            return null;
        }

        const value = String(tanggalLahir);
        const birthDate = value.includes('T')
            ? new Date(value)
            : new Date(value + 'T00:00:00');

        if (Number.isNaN(birthDate.getTime())) {
            return null;
        }

        const today = new Date();
        let umur = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            umur--;
        }

        return umur;
    }

    // ============================================
    // DYNAMIC FORM: Show/Hide sections based on jenis_kunjungan
    // ============================================
    $('#jenis_kunjungan').on('change', function() {
        const jenis = $(this).val();
        
        // Hide all dynamic sections
        $('.dynamic-section').hide();
        
        // Remove required from all dynamic fields
        $('.dynamic-section input, .dynamic-section textarea, .dynamic-section select').prop('required', false);
        
        // Show specific section and set required fields
        if (jenis === 'hamil') {
            $('#section-hamil').show();
        }
        if (jenis === 'kb') {
            $('#section-kb').show();
            $('#metode_kb').prop('required', true);
            $('#jumlah_anak_laki').prop('required', true);
            $('#jumlah_anak_perempuan').prop('required', true);
        }
        if (jenis === 'imunisasi') {
            $('#section-imunisasi').show();
            if ($('#vaccine-container .vaccine-item').length === 0) {
                addVaccineRow();
            }
            $('#vaccine-container .vaccine-field').prop('required', true);
        }
    });

    $('#add-vaccine').on('click', addVaccineRow);

    $(document).on('click', '.remove-vaccine', function() {
        $(this).closest('.vaccine-item').remove();
    });

    // Dynamic detail KB
    $('#metode_kb').on('change', function() {
        const metode = $(this).val();
        const detailSelect = $('#jenis_detail');

        detailSelect.empty();
        detailSelect.append('<option value="">-- Pilih Detail --</option>');

        if (metode === 'suntik') {
            detailSelect.append('<option value="1_bulan">1 Bulan</option>');
            detailSelect.append('<option value="2_bulan">2 Bulan</option>');
            detailSelect.append('<option value="3_bulan">3 Bulan</option>');
            detailSelect.append('<option value="f3">F3</option>');
        }

        if (metode === 'pil') {
            detailSelect.append('<option value="andalan">Andalan</option>');
            detailSelect.append('<option value="laktasi">Laktasi</option>');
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
                            text: item.nama + ' - ' + item.alamat,
                            tanggal_lahir: item.tanggal_lahir // Tambahkan tanggal lahir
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
    
    // ============================================
    // AUTO-DETECT: Jenis Pemeriksaan berdasarkan umur pasien
    // ============================================
    $('#id_pasien').on('select2:select', function (e) {
        const data = e.params.data;
        const umurTahun = hitungUmur(data.tanggal_lahir);
        const eligible = umurTahun !== null && umurTahun <= 5;

        updateImunisasiEligibility(eligible, !!data.tanggal_lahir);

        // Auto-select jenis pemeriksaan berdasarkan umur
        if (umurTahun !== null && umurTahun <= 5) {
            $('#jenis_kunjungan').val('anak').trigger('change');
        }
    });

    $('#id_pasien').on('select2:unselect', function () {
        updateImunisasiEligibility(false, false);
    });

    updateImunisasiEligibility(false, false);
});
</script>
@endpush

