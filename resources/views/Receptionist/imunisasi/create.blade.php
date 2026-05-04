@extends('adminlte::page')

@section('title', 'Registrasi Vaksinasi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Registrasi Vaksinasi</h1>
        <p class="text-muted mb-0 small">Form pendaftaran imunisasi bayi/anak</p>
    </div>
    <a href="{{ route('administrasi.imunisasi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@stop

@section('content')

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

<div class="card">
    <div class="card-header bg-theme-primary">
        <h3 class="card-title text-white">
            <i class="fas fa-syringe"></i> Form Registrasi Vaksinasi
        </h3>
    </div>

    <form action="{{ route('administrasi.imunisasi.store') }}" method="POST">
        @csrf

        <div class="card-body">

            {{-- BAYI --}}
            <div class="form-group">
                <label for="baby_id">
                    Pilih Bayi <span class="text-danger">*</span>
                </label>
                <select id="baby_id"
                        name="baby_id"
                        class="form-control select2"
                        required>
                    <option value="">-- Pilih Bayi --</option>
                </select>
                <small class="form-text text-muted">Ketik nama bayi atau nama ibu untuk mencari</small>
            </div>

            {{-- TANGGAL REGISTRASI --}}
            <div class="form-group">
                <label for="tanggal_registrasi">
                    Tanggal Registrasi <span class="text-danger">*</span>
                </label>
                <input type="date" 
                       name="tanggal_registrasi" 
                       id="tanggal_registrasi" 
                       class="form-control" 
                       value="{{ old('tanggal_registrasi', date('Y-m-d')) }}"
                       required>
            </div>

            <hr class="my-4">

            {{-- DAFTAR VAKSIN --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Daftar Vaksin
                </h5>
                <button type="button" class="btn btn-sm btn-success" id="addVaccineBtn">
                    <i class="fas fa-plus"></i> Tambah Vaksin
                </button>
            </div>

            <div id="vaccineContainer">
                {{-- Dynamic vaccine rows will be inserted here --}}
            </div>

            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle"></i> 
                <strong>Info:</strong> Minimal harus menambahkan 1 vaksin. Harga akan diisi saat proses vaksinasi.
            </div>

        </div>

        <div class="card-footer">
            <div class="d-flex justify-content-end">
                <a href="{{ route('administrasi.imunisasi.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-theme-primary">
                    <i class="fas fa-save"></i> Simpan Registrasi
                </button>
            </div>
        </div>

    </form>
</div>

@stop

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .font-weight-bold { font-weight: 700; }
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
    .vaccine-row {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px;
        border: 1px solid #dee2e6;
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    let vaccineIndex = 0;

    // ============================================
    // SELECT2: Baby search
    // ============================================
    $('#baby_id').select2({
        placeholder: 'Ketik untuk mencari nama bayi...',
        allowClear: true,
        width: '100%',
        ajax: {
            url: '{{ route('administrasi.ajax.bayi-search') }}',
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
                            text: 'Tidak ada data bayi'
                        }]
                    };
                }
                return {
                    results: $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.nama + ' (' + item.usia + ') — Ibu: ' + item.nama_ibu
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
    // DYNAMIC VACCINE ROWS
    // ============================================
    
    const vaccineList = {!! json_encode($jenisVaksin) !!};

    // Add vaccine row
    $('#addVaccineBtn').click(function() {
        addVaccineRow();
    });

    function addVaccineRow() {
        const row = `
            <div class="vaccine-row" data-index="${vaccineIndex}">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-0">
                            <label>Jenis Vaksin <span class="text-danger">*</span></label>
                            <select name="vaccines[${vaccineIndex}][jenis_vaksin]" class="form-control" required>
                                <option value="">-- Pilih Jenis Vaksin --</option>
                                ${Object.entries(vaccineList).map(([key, value]) => 
                                    `<option value="${key}">${value}</option>`
                                ).join('')}
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-0">
                            <label>Dosis Ke- <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="vaccines[${vaccineIndex}][dosis_ke]" 
                                   class="form-control" 
                                   min="1" 
                                   max="5" 
                                   value="1" 
                                   required>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-block remove-vaccine">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('#vaccineContainer').append(row);
        vaccineIndex++;
    }

    // Remove vaccine row
    $(document).on('click', '.remove-vaccine', function() {
        $(this).closest('.vaccine-row').remove();
    });

    // Add first row on page load
    addVaccineRow();

    // Validation before submit
    $('form').submit(function(e) {
        const vaccineCount = $('.vaccine-row').length;
        if (vaccineCount === 0) {
            e.preventDefault();
            alert('Minimal harus menambahkan 1 vaksin!');
            return false;
        }
    });
});
</script>
@endpush
