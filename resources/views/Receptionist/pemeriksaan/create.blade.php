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
                    <option value="anak">Pemeriksaan Anak</option>
                    <option value="kb">Keluarga Berencana (KB)</option>
                </select>
                <small class="form-text text-muted">Untuk anak dibawah 5 tahun akan otomatis dipilih "Pemeriksaan Anak"</small>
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
                    <x-heroicon name="" class="w-5 h-5 inline-block" /> Data Kehamilan
                </h5>
                
                <div class="alert alert-info">
                    <strong>Info:</strong> Keluhan, Tensi & Berat Badan sudah terisi di atas. Tambahkan data khusus kehamilan di bawah.
                </div>
                
                <div class="row">
                    {{-- HPHT --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="hpht">HPHT - Hari Pertama Haid Terakhir</label>
                            <input type="date" name="hpht" id="hpht" 
                                   class="form-control">
                            <small class="form-text text-muted">Cukup isi saat awal kehamilan. Kunjungan berikutnya boleh dikosongkan (otomatis pakai HPHT terakhir).</small>
                        </div>
                    </div>

                    {{-- USIA KEHAMILAN --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="usia_kehamilan">Usia Kehamilan (minggu) <span class="text-danger">*</span></label>
                            <input type="number" name="usia_kehamilan" id="usia_kehamilan" 
                                   class="form-control" min="1" max="42" placeholder="1-42">
                            <small class="form-text text-muted">Masukkan minggu kehamilan</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Trimester</label>
                            <input type="text" id="trimester_display" class="form-control" readonly 
                                   style="background-color: #f0f0f0;" placeholder="Auto">
                            <small class="form-text text-muted">Otomatis terisi</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Estimasi HPL</label>
                            <input type="text" id="estimasi_lahir_display" class="form-control" readonly 
                                   style="background-color: #f0f0f0;" placeholder="Auto">
                            <small class="form-text text-muted">Hari Perkiraan Lahir</small>
                        </div>
                    </div>
                </div>

                <div class="row">
                    {{-- LILA --}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="lila">LILA - Lingkar Lengan Atas (cm) <span class="text-danger">*</span></label>
                            <input type="number" name="lila" id="lila" 
                                   class="form-control" step="0.1" min="10" max="50" placeholder="Contoh: 24.5">
                            <small class="form-text text-muted">Standar normal: ≥ 23.5 cm</small>
                        </div>
                        {{-- Warning KEK --}}
                        <div id="warning-kek" class="alert alert-warning" style="display: none;">
                            <strong>⚠️ Perhatian:</strong> LILA &lt; 23.5 cm menunjukkan <strong>KEK (Kurang Energi Kronis)</strong>. 
                            Pasien membutuhkan asupan nutrisi tambahan dan pemantauan khusus.
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION KB --}}
            <div id="section-kb" class="dynamic-section" style="display: none;">
                <hr class="my-4">
                <h5 class="mb-3 text-warning">
                    <x-heroicon name="" class="w-5 h-5 inline-block" /> Data Keluarga Berencana (KB)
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
            $('#usia_kehamilan').prop('required', true);
            $('#lila').prop('required', true);
        }
        if (jenis === 'kb') {
            $('#section-kb').show();
            $('#metode_kb').prop('required', true);
            $('#jumlah_anak_laki').prop('required', true);
            $('#jumlah_anak_perempuan').prop('required', true);
        }
        // For 'umum' and 'anak': no additional sections needed
    });

    // ============================================
    // PREGNANCY CALCULATIONS
    // ============================================
    
    // Calculate Usia Kehamilan from HPHT
    $('#hpht').on('change', function() {
        const hpht = new Date($(this).val());
        
        if (!isNaN(hpht.getTime())) {
            const today = new Date();
            const diffTime = Math.abs(today - hpht);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const usiaKehamilan = Math.floor(diffDays / 7);
            
            if (usiaKehamilan >= 0 && usiaKehamilan <= 42) {
                $('#usia_kehamilan').val(usiaKehamilan).trigger('input');
            }
        }
    });
    
    // Calculate Trimester from usia kehamilan
    $('#usia_kehamilan').on('input', function() {
        const minggu = parseInt($(this).val()) || 0;
        let trimester = '';
        
        if (minggu >= 1 && minggu <= 13) {
            trimester = 'Trimester 1 (Minggu ke-' + minggu + ')';
        } else if (minggu >= 14 && minggu <= 27) {
            trimester = 'Trimester 2 (Minggu ke-' + minggu + ')';
        } else if (minggu >= 28 && minggu <= 42) {
            trimester = 'Trimester 3 (Minggu ke-' + minggu + ')';
        } else if (minggu > 42) {
            trimester = '⚠️ Lewat waktu (Minggu ke-' + minggu + ')';
        } else {
            trimester = '';
        }
        
        $('#trimester_display').val(trimester);
        
        // Calculate HPL (Hari Perkiraan Lahir) - 40 minggu dari sekarang dikurangi usia kehamilan
        if (minggu > 0 && minggu <= 42) {
            const today = new Date();
            const sisaMinggu = 40 - minggu;
            const estimasiLahir = new Date(today.getTime() + (sisaMinggu * 7 * 24 * 60 * 60 * 1000));
            
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            const hplFormatted = estimasiLahir.toLocaleDateString('id-ID', options);
            
            $('#estimasi_lahir_display').val(hplFormatted);
        } else {
            $('#estimasi_lahir_display').val('');
        }
    });
    
    // Check KEK status based on LILA
    $('#lila').on('input', function() {
        const lila = parseFloat($(this).val()) || 0;
        const warningKek = $('#warning-kek');
        
        if (lila > 0 && lila < 23.5) {
            warningKek.fadeIn();
        } else {
            warningKek.fadeOut();
        }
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
                            text: item.nama + ' — ' + item.alamat,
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
        
        if (data.tanggal_lahir) {
            // Hitung umur dari tanggal lahir
            const birthDate = new Date(data.tanggal_lahir);
            const today = new Date();
            let umurTahun = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            // Koreksi jika belum ulang tahun di tahun ini
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                umurTahun--;
            }
            
            console.log('Umur pasien:', umurTahun, 'tahun');
            
            // Auto-select jenis pemeriksaan berdasarkan umur
            if (umurTahun < 5) {
                // Pasien anak dibawah 5 tahun
                $('#jenis_kunjungan').val('anak').trigger('change');
                
                // Tampilkan notifikasi di console
                console.log('✓ Auto-select: Pemeriksaan Anak (umur ' + umurTahun + ' tahun)');
            } else {
                // Pasien diatas 5 tahun - biarkan user pilih
                console.log('Pasien diatas 5 tahun, silakan pilih jenis pemeriksaan');
            }
        }
    });
});
</script>
@endpush
