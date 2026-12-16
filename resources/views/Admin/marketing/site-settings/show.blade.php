@extends('adminlte::page')

@section('title', 'Detail Site Settings')

@section('content_header')
<h1><i class="fas fa-cog"></i> Detail Site Settings</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $siteSetting->site_name }}</h3>
        <div class="card-tools">
            <a href="{{ route('management.site-settings.edit', $siteSetting) }}" class="btn btn-flat btn-flat-amber btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('management.site-settings.index') }}" class="btn btn-theme-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                @if($siteSetting->logo_path)
                    <img src="{{ \App\Support\Media::url($siteSetting->logo_path) }}" alt="Logo" class="img-fluid img-thumbnail mb-3" style="max-height: 160px;">
                @else
                    <div class="border rounded p-5 text-muted mb-3"><i class="fas fa-hospital fa-3x"></i><br>Belum ada logo</div>
                @endif
                @php($buildingUrl = \App\Support\Media::url($siteSetting->building_photo))
                @if($buildingUrl)
                    <img src="{{ $buildingUrl }}" alt="Foto gedung" class="img-fluid rounded mb-3" style="max-height: 200px;">
                @endif
                @if($siteSetting->is_active)
                    <span class="badge badge-success"><i class="fas fa-check-circle"></i> Aktif</span>
                @else
                    <span class="badge badge-secondary"><i class="fas fa-times-circle"></i> Tidak Aktif</span>
                @endif
            </div>

            <div class="col-md-8">
                <table class="table table-sm table-bordered">
                    <tbody>
                        <tr><th width="30%">Nama Situs</th><td>{{ $siteSetting->site_name }}</td></tr>
                        <tr><th>Subtitle</th><td>{{ $siteSetting->site_subtitle ?: '-' }}</td></tr>
                        <tr><th>Telepon</th><td>{{ $siteSetting->phone ?: '-' }}</td></tr>
                        <tr><th>Telepon Alternatif</th><td>{{ $siteSetting->phone_alt ?: '-' }}</td></tr>
                        <tr><th>Email</th><td>{{ $siteSetting->email ?: '-' }}</td></tr>
                        <tr><th>Email Alternatif</th><td>{{ $siteSetting->email_alt ?: '-' }}</td></tr>
                        <tr><th>WhatsApp</th><td>{{ $siteSetting->whatsapp ?: '-' }}</td></tr>
                        <tr><th>Alamat</th><td>{{ $siteSetting->address ?: '-' }}</td></tr>
                        <tr><th>Google Maps URL</th><td>{{ $siteSetting->google_maps_url ?: '-' }}</td></tr>
                        <tr><th>Footer Text</th><td>{{ $siteSetting->footer_text ?: '-' }}</td></tr>
                        <tr><th>Meta Description</th><td>{{ $siteSetting->meta_description ?: '-' }}</td></tr>
                        <tr><th>Meta Keywords</th><td>{{ $siteSetting->meta_keywords ?: '-' }}</td></tr>
                        <tr>
                            <th>Media Sosial</th>
                            <td>
                                @forelse(($siteSetting->social_media ?? []) as $platform => $url)
                                    @if($url)
                                        <div><strong>{{ ucfirst($platform) }}:</strong> <a href="{{ $url }}" target="_blank" rel="noopener">{{ $url }}</a></div>
                                    @endif
                                @empty
                                    -
                                @endforelse
                            </td>
                        </tr>
                        <tr><th>Terakhir Update</th><td>{{ $siteSetting->updated_at?->format('d M Y H:i') ?? '-' }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if($siteSetting->google_maps_embed)
            <hr>
            <h5><i class="fas fa-map-marker-alt"></i> Google Maps Embed</h5>
            <div class="border rounded p-2" style="max-height: 360px; overflow: hidden;">
                {!! $siteSetting->google_maps_embed !!}
            </div>
        @endif
    </div>
</div>
@stop
