@extends('adminlte::page')

@section('title', 'Proses Vaksinasi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Proses Vaksinasi</h1>
        <p class="text-muted mb-0 small">Isi data harga dan catatan vaksinasi</p>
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

{{-- INFO REGISTRASI --}}
<div class="card bg-info mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <strong>Nomor Antrian:</strong><br>
                <h4 class="mb-0">{{ $registration->nomor_antrian }}</h4>
            </div>
            <div class="col-md-3">
                <strong>Nama Bayi:</strong><br>
                {{ $registration->baby->nama_bayi }}
            </div>
            <div class="col-md-3">
                <strong>Tanggal Registrasi:</strong><br>
                {{ $registration->tanggal_registrasi->format('d M Y') }}
            </div>
            <div class="col-md-3">
                <strong>Jumlah Vaksin:</strong><br>
                <span class="badge badge-light">{{ $registration->jumlah_vaksin }} Vaksin</span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-success">
        <h3 class="card-title text-white">
            <i class="fas fa-syringe"></i> Form Proses Vaksinasi
        </h3>
    </div>

    <form action="{{ route('administrasi.imunisasi.updateProses', $registration->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> 
                <strong>Perhatian:</strong> Setelah proses selesai, status akan berubah menjadi <strong>Completed</strong> dan tidak dapat diubah lagi.
            </div>

            @foreach($registration->vaccines as $index => $vaccine)
            <div class="vaccine-process-card mb-3 p-3" style="background: #f8f9fa; border-radius: 5px; border: 1px solid #dee2e6;">
                <h5 class="mb-3">
                    <i class="fas fa-syringe"></i> Vaksin {{ $index + 1 }}: {{ $vaccine->jenis_vaksin }} (Dosis ke-{{ $vaccine->dosis_ke }})
                </h5>

                <input type="hidden" name="vaccines[{{ $index }}][id]" value="{{ $vaccine->id }}">

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="vaccines[{{ $index }}][harga]" 
                                   class="form-control" 
                                   min="0" 
                                   step="1000"
                                   placeholder="Contoh: 150000"
                                   value="{{ old('vaccines.'.$index.'.harga') }}"
                                   required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Lokasi Suntik</label>
                            <input type="text" 
                                   name="vaccines[{{ $index }}][lokasi_suntik]" 
                                   class="form-control" 
                                   placeholder="Contoh: Lengan kiri"
                                   value="{{ old('vaccines.'.$index.'.lokasi_suntik') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="vaccines[{{ $index }}][catatan]" 
                                      class="form-control" 
                                      rows="2" 
                                      placeholder="Reaksi alergi atau efek samping (jika ada)">{{ old('vaccines.'.$index.'.catatan') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle"></i> 
                <strong>Info:</strong> Pastikan semua data sudah benar sebelum menekan tombol "Selesai Vaksinasi".
            </div>

        </div>

        <div class="card-footer">
            <div class="d-flex justify-content-end">
                <a href="{{ route('administrasi.imunisasi.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Selesai Vaksinasi
                </button>
            </div>
        </div>

    </form>
</div>

@stop

@push('css')
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .font-weight-bold { font-weight: 700; }
</style>
@endpush

@push('js')
<script>
$(document).ready(function() {
    // Confirmation before submit
    $('form').submit(function(e) {
        const confirmation = confirm('Yakin ingin menyelesaikan vaksinasi ini? Status akan berubah menjadi Completed dan tidak dapat diubah lagi.');
        if (!confirmation) {
            e.preventDefault();
            return false;
        }
    });
});
</script>
@endpush
