@extends('adminlte::page')

@section('title', 'Detail Kontak')

@section('content_header')
    <h1>Detail Kontak</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Kontak</h3>
                <div class="card-tools">
                    <a href="{{ route('management.contact.edit', $contact->id) }}" class="btn btn-sm btn-flat btn-flat-amber">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('management.contact.index') }}" class="btn btn-sm btn-theme-outline">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="200">Judul</th>
                                <td>{{ $contact->title }}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $contact->description }}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $contact->address }}</td>
                            </tr>
                            <tr>
                                <th>Telepon</th>
                                <td>
                                    {{ $contact->phone }}
                                    @if($contact->phone_alt)
                                        <br>{{ $contact->phone_alt }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>
                                    {{ $contact->email }}
                                    @if($contact->email_alt)
                                        <br>{{ $contact->email_alt }}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>WhatsApp</th>
                                <td>{{ $contact->whatsapp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jam Operasional</th>
                                <td>{{ $contact->operating_hours ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h5>Media Sosial</h5>
                        <table class="table table-bordered">
                            @if($contact->social_media)
                                @foreach($contact->social_media as $platform => $url)
                                    <tr>
                                        <th width="150">
                                            <i class="fab fa-{{ $platform }}"></i> {{ ucfirst($platform) }}
                                        </th>
                                        <td>
                                            @if($url)
                                                <a href="{{ $url }}" target="_blank">{{ $url }}</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="2" class="text-center">Belum ada media sosial</td>
                                </tr>
                            @endif
                        </table>

                        <table class="table table-bordered mt-3">
                            <tr>
                                <th width="150">Status</th>
                                <td>
                                    @if($contact->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate</th>
                                <td>{{ $contact->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
