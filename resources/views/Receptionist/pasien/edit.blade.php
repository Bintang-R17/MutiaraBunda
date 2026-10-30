@extends('adminlte::page')

@section('title', 'Edit Pasien')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Edit Pasien</h1>
        <p class="text-muted mb-0 small">Ubah data pasien yang sudah ada</p>
    </div>
    <a href="{{ route('administrasi.pasien.index') }}" class="btn btn-outline-secondary btn-sm">
        <x-heroicon name="arrow-left" class="w-4 h-4 inline-block" /> Kembali
    </a>
</div>
@stop

@section('content')

{{-- INFO BOX --}}
{{-- <div class="row mb-3">
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-warning">
                <i class="fas fa-user-edit"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Manajemen Pasien</span>
                <span class="info-box-number">Update Data</span>
            </div>
        </div>
    </div>
</div> --}}

{{-- CARD FORM --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Form Edit Data Pasien
        </h3>
    </div>

    <form action="{{ route('administrasi.pasien.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- DATA PRIBADI --}}
            <h5 class="mb-3 font-weight-semibold text-secondary">
                <i class="fas fa-user"></i> Data Pribadi
            </h5>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama">Nama Pasien <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" 
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $pasien->nama) }}" required>
                        @error('nama')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama_kk">Nama Kepala Keluarga</label>
                        <input type="text" name="nama_kk" id="nama_kk" 
                               class="form-control @error('nama_kk') is-invalid @enderror"
                               value="{{ old('nama_kk', $pasien->nama_kk) }}"
                               placeholder="Nama KK (jika berbeda)">
                        @error('nama_kk')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Kosongkan jika pasien adalah kepala keluarga</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nik">NIK (Nomor Induk Kependudukan)</label>
                        <input type="text" name="nik" id="nik" 
                               class="form-control @error('nik') is-invalid @enderror"
                               value="{{ old('nik', $pasien->nik ?? '') }}"
                               placeholder="16 digit NIK" maxlength="16">
                        @error('nik')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        @if($pasien->nik)
                            <small class="form-text text-success">
                                <i class="fas fa-check-circle"></i> NIK sudah tersimpan (ter-enkripsi). Kosongkan jika tidak ingin mengubah.
                            </small>
                        @else
                            <small class="form-text text-muted">
                                <i class="fas fa-lock text-success"></i> Data NIK akan dienkripsi untuk keamanan
                            </small>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="no_telp">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telp" id="no_telp" 
                               class="form-control @error('no_telp') is-invalid @enderror"
                               value="{{ old('no_telp', $pasien->no_telp) }}" required>
                        @error('no_telp')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- ALAMAT DETAIL --}}
            <h5 class="mb-3 font-weight-semibold text-secondary">
                <i class="fas fa-map-marker-alt"></i> Alamat Lengkap
            </h5>

            <div class="form-group">
                <label for="alamat">Alamat <span class="text-danger">*</span></label>
                <input type="text" name="alamat" id="alamat" 
                       class="form-control @error('alamat') is-invalid @enderror"
                       value="{{ old('alamat', $pasien->alamat) }}"
                       placeholder="Jalan, Nomor Rumah, Kelurahan/Desa" required>
                @error('alamat')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="dukuh">Dukuh/Dusun</label>
                        <input type="text" name="dukuh" id="dukuh" 
                               class="form-control @error('dukuh') is-invalid @enderror"
                               value="{{ old('dukuh', $pasien->dukuh) }}"
                               placeholder="Nama Dukuh/Dusun">
                        @error('dukuh')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="rt">RT</label>
                        <input type="text" name="rt" id="rt" 
                               class="form-control @error('rt') is-invalid @enderror"
                               value="{{ old('rt', $pasien->rt) }}"
                               placeholder="000" maxlength="3">
                        @error('rt')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="rw">RW</label>
                        <input type="text" name="rw" id="rw" 
                               class="form-control @error('rw') is-invalid @enderror"
                               value="{{ old('rw', $pasien->rw) }}"
                               placeholder="000" maxlength="3">
                        @error('rw')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="desa">Desa/Kelurahan</label>
                        <input type="text" name="desa" id="desa" 
                               class="form-control @error('desa') is-invalid @enderror"
                               value="{{ old('desa', $pasien->desa) }}"
                               placeholder="Nama Desa/Kelurahan">
                        @error('desa')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="kecamatan">Kecamatan</label>
                        <input type="text" name="kecamatan" id="kecamatan" 
                               class="form-control @error('kecamatan') is-invalid @enderror"
                               value="{{ old('kecamatan', $pasien->kecamatan) }}"
                               placeholder="Nama Kecamatan">
                        @error('kecamatan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="kabupaten">Kabupaten/Kota</label>
                        <input type="text" name="kabupaten" id="kabupaten" 
                               class="form-control @error('kabupaten') is-invalid @enderror"
                               value="{{ old('kabupaten', $pasien->kabupaten) }}"
                               placeholder="Nama Kabupaten/Kota">
                        @error('kabupaten')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <hr class="my-4">

            {{-- DATA TAMBAHAN --}}
            <h5 class="mb-3 font-weight-semibold text-secondary">
                <i class="fas fa-info-circle"></i> Data Tambahan
            </h5>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" 
                               class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir', $pasien->tanggal_lahir?->format('Y-m-d')) }}" required>
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" id="jenis_kelamin" 
                                class="form-control @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row" id="parent-fields" style="display: none;">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama_ibu">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="nama_ibu"
                               class="form-control @error('nama_ibu') is-invalid @enderror"
                               value="{{ old('nama_ibu', $pasien->nama_ibu) }}" placeholder="Nama ibu pasien">
                        @error('nama_ibu')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nama_ayah">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="nama_ayah"
                               class="form-control @error('nama_ayah') is-invalid @enderror"
                               value="{{ old('nama_ayah', $pasien->nama_ayah) }}" placeholder="Nama ayah pasien">
                        @error('nama_ayah')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <small class="form-text text-muted mb-3">Data orang tua ditampilkan untuk pasien berusia 5 tahun atau kurang.</small>
                </div>
            </div>

            <div class="alert" style="background-color: var(--mb-primary-soft, #e6f4f2); border-color: var(--mb-primary-border-soft, #9fd6cf); color: var(--mb-primary-ink, #0d5f57);">
                <x-heroicon name="information-circle" class="w-5 h-5 inline-block" />
                Field bertanda <span class="text-danger">*</span> wajib diisi.
            </div>

        </div>

        <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
            <div class="d-flex justify-content-end gap-2">
                <button type="reset" class="btn btn-outline-secondary">
                    <x-heroicon name="arrow-path" class="w-4 h-4 inline-block" /> Reset
                </button>
                <button type="submit" class="btn btn-theme-primary">
                    <x-heroicon name="check" class="w-4 h-4 inline-block" /> Update Data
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
    
    /* Typography */
    .font-weight-semibold { font-weight: 600; }
    
    /* Button Gap */
    .gap-2 > * + * { margin-left: 0.5rem; }
</style>
@endpush

@push('js')
<script>
$(function () {
    function toggleParentFields() {
        const value = $('#tanggal_lahir').val();
        if (!value) {
            $('#parent-fields').hide();
            return;
        }

        const birthDate = new Date(value + 'T00:00:00');
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }

        $('#parent-fields').toggle(age <= 5);
    }

    $('#tanggal_lahir').on('change input', toggleParentFields);
    toggleParentFields();
});
</script>
@endpush
