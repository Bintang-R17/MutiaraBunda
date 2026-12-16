@extends('adminlte::page')

@section('title', 'Detail Tim Bidan')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Detail Tim Bidan</h1>
        <div>
            <a href="{{ route('management.marketing.team.edit', $team) }}" class="btn btn-flat btn-flat-amber">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('management.marketing.team.index') }}" class="btn btn-theme-outline">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($team->photo)
                        <img src="{{ \App\Support\Media::url($team->photo) }}" 
                             alt="{{ $team->name }}" 
                             class="img-fluid rounded mb-3"
                             style="max-width: 100%;">
                    @else
                        <img src="https://via.placeholder.com/300x300?text=No+Photo" 
                             alt="No Photo" 
                             class="img-fluid rounded mb-3">
                    @endif
                    
                    <h4>{{ $team->name }}</h4>
                    <p class="text-primary mb-3"><strong>{{ $team->speciality }}</strong></p>
                    
                    @if($team->is_active)
                        <span class="badge badge-success badge-lg">Aktif</span>
                    @else
                        <span class="badge badge-secondary badge-lg">Nonaktif</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Informasi Lengkap</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%">Nama Lengkap</th>
                                <td>{{ $team->name }}</td>
                            </tr>
                            <tr>
                                <th>Spesialisasi</th>
                                <td>{{ $team->speciality }}</td>
                            </tr>
                            <tr>
                                <th>Pendidikan</th>
                                <td>{{ $team->education ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pengalaman</th>
                                <td>{{ $team->experience ? $team->experience . ' Tahun' : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jadwal Praktik</th>
                                <td>
                                    @if($team->schedule_entries && count($team->schedule_entries) > 0)
                                        <ul class="mb-0 pl-3">
                                            @foreach($team->schedule_entries as $schedule)
                                                <li>
                                                    {{ $schedule['day'] ?? ($schedule['label'] ?? '-') }}
                                                    @if(!empty($schedule['start']) && !empty($schedule['end']))
                                                        : {{ $schedule['start'] }} - {{ $schedule['end'] }}
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $team->description ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Urutan Tampilan</th>
                                <td>{{ $team->display_order }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($team->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-secondary">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $team->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diupdate</th>
                                <td>{{ $team->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <form action="{{ route('management.marketing.team.destroy', $team) }}" 
                          method="POST" 
                          data-confirm="Yakin ingin menghapus data ini?" data-loading
                          class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-flat btn-flat-danger">
                            <i class="fas fa-trash"></i> Hapus Tim Bidan
                        </button>
                    </form>
                    <a href="{{ route('management.marketing.team.edit', $team) }}" class="btn btn-flat btn-flat-amber">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('management.marketing.team.index') }}" class="btn btn-theme-outline">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
