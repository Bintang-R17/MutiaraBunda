@extends('adminlte::page')

@section('title', 'Detail Section About')

@section('content_header')
<h1><i class="fas fa-info-circle"></i> Detail Section About</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Informasi Section About</h3>
        <div class="card-tools">
            <a href="{{ route('management.about.edit', $about) }}" class="btn btn-flat btn-flat-amber btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('management.about.index') }}" class="btn btn-theme-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th width="30%">Judul</th>
                            <td>{{ $about->title }}</td>
                        </tr>
                        <tr>
                            <th>Teks Pembuka</th>
                            <td>{{ $about->lead_text }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $about->description }}</td>
                        </tr>
                        <tr>
                            <th>Visi</th>
                            <td>{{ $about->vision ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Misi</th>
                            <td>{{ $about->mission ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Gambar</th>
                            <td>
                                @if($about->image_path)
                                <img src="{{ \App\Support\Media::url($about->image_path) }}" alt="About Image" class="img-fluid" style="max-width: 400px;">
                                @else
                                <span class="badge badge-secondary">No Image</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($about->is_active)
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check-circle"></i> Aktif
                                </span>
                                @else
                                <span class="badge badge-secondary badge-lg">
                                    <i class="fas fa-times-circle"></i> Tidak Aktif
                                </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $about->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate</th>
                            <td>{{ $about->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-md-4">
                <!-- Statistics Card -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Statistik</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-box bg-gradient-info">
                            <span class="info-box-icon"><i class="fas fa-users"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Pasien Dilayani</span>
                                <span class="info-box-number">{{ number_format($about->patients_count) }}+</span>
                            </div>
                        </div>

                        <div class="info-box bg-gradient-success">
                            <span class="info-box-icon"><i class="fas fa-user-md"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Bidan Profesional</span>
                                <span class="info-box-number">{{ $about->doctors_count }}+</span>
                            </div>
                        </div>

                        <div class="info-box bg-gradient-warning">
                            <span class="info-box-icon"><i class="fas fa-calendar"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Tahun Berpengalaman</span>
                                <span class="info-box-number">{{ $about->experience_years }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Features Card -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Fitur Layanan</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-{{ $about->service_24h ? 'check-circle text-success' : 'times-circle text-danger' }}"></i>
                                Pelayanan 24 Jam
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-{{ $about->professional_team ? 'check-circle text-success' : 'times-circle text-danger' }}"></i>
                                Tim Medis Profesional
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-{{ $about->modern_equipment ? 'check-circle text-success' : 'times-circle text-danger' }}"></i>
                                Peralatan Modern
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-{{ $about->clean_environment ? 'check-circle text-success' : 'times-circle text-danger' }}"></i>
                                Lingkungan Bersih
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Aksi</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('management.about.toggle-active', $about) }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-toggle btn-block" aria-pressed="{{ $about->is_active ? 'true' : 'false' }}">
                                <i class="fas fa-{{ $about->is_active ? 'toggle-off' : 'toggle-on' }}" aria-hidden="true"></i>
                                {{ $about->is_active ? 'Nonaktifkan' : 'Aktifkan' }} Section
                            </button>
                        </form>

                        <form action="{{ route('management.about.destroy', $about) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus section ini?" data-loading>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-flat btn-flat-danger btn-block">
                                <i class="fas fa-trash"></i> Hapus Section
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .badge-lg {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
</style>
@stop
