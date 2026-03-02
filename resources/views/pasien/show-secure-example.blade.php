{{-- 
    CONTOH BLADE TEMPLATE: Menampilkan NIK dengan Aman
    File: resources/views/pasien/show-secure-example.blade.php
--}}

@extends('adminlte::page')

@section('title', 'Detail Pasien - ' . $pasien->nama)

@section('content_header')
    <h1>Detail Pasien</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Pasien</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th width="200">ID Pasien</th>
                            <td>{{ $pasien->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama Lengkap</th>
                            <td>{{ $pasien->nama }}</td>
                        </tr>
                        <tr>
                            <th>Nama KK</th>
                            <td>{{ $pasien->nama_kk ?? '-' }}</td>
                        </tr>
                        
                        {{-- CONTOH 1: NIK dengan Role-Based Display --}}
                        <tr>
                            <th>
                                NIK
                                @if($pasien->canAccessFullNik())
                                    <span class="badge badge-success badge-sm">Full Access</span>
                                @else
                                    <span class="badge badge-warning badge-sm">Limited Access</span>
                                @endif
                            </th>
                            <td>
                                {{-- Tampilkan NIK sesuai role --}}
                                <code>{{ $pasien->nik_secure }}</code>
                                
                                {{-- Indikator jika NIK ter-mask --}}
                                @if(!$pasien->canAccessFullNik())
                                    <small class="text-muted">
                                        <i class="fas fa-eye-slash"></i> 
                                        NIK disembunyikan sebagian untuk keamanan
                                    </small>
                                @endif
                            </td>
                        </tr>

                        {{-- CONTOH 2: Alamat Lengkap --}}
                        <tr>
                            <th>Alamat</th>
                            <td>
                                {{ $pasien->alamat }}
                                @if($pasien->dukuh || $pasien->rt || $pasien->rw)
                                    <br>
                                    <small class="text-muted">
                                        @if($pasien->dukuh)
                                            Dukuh: {{ $pasien->dukuh }}
                                        @endif
                                        @if($pasien->rt)
                                            | RT: {{ $pasien->rt }}
                                        @endif
                                        @if($pasien->rw)
                                            | RW: {{ $pasien->rw }}
                                        @endif
                                    </small>
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <th>No. Telepon</th>
                            <td>{{ $pasien->no_telp }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Lahir</th>
                            <td>{{ $pasien->tanggal_lahir->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Umur</th>
                            <td>{{ $pasien->umur_lengkap }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                    </tbody>
                </table>

                {{-- CONTOH 3: Tombol dengan Proteksi Akses --}}
                <div class="mt-3">
                    <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit Data
                    </a>
                    
                    @if($pasien->canAccessFullNik())
                        {{-- Hanya tampil untuk role yang authorized --}}
                        <a href="{{ route('pasien.print-card', $pasien->id) }}" 
                           class="btn btn-primary" target="_blank">
                            <i class="fas fa-print"></i> Cetak Kartu (Full NIK)
                        </a>
                    @else
                        {{-- Untuk role lain, cetak tanpa NIK penuh --}}
                        <a href="{{ route('pasien.print-card', $pasien->id) }}" 
                           class="btn btn-secondary" target="_blank">
                            <i class="fas fa-print"></i> Cetak Kartu (Masked)
                        </a>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        {{-- Khusus admin: lihat audit trail --}}
                        <a href="{{ route('pasien.audit-trail', $pasien->id) }}" 
                           class="btn btn-info">
                            <i class="fas fa-history"></i> Lihat Audit Trail
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- CONTOH 4: Info Box Keamanan --}}
        @if($pasien->canAccessFullNik())
        <div class="alert alert-info">
            <h5><i class="icon fas fa-info-circle"></i> Informasi Keamanan</h5>
            Anda memiliki akses penuh ke NIK pasien. Akses ini dicatat dalam audit log sistem.
            <br><small>User: {{ auth()->user()->username }} | Role: {{ auth()->user()->role }} | Waktu: {{ now()->format('d/m/Y H:i:s') }}</small>
        </div>
        @else
        <div class="alert alert-warning">
            <h5><i class="icon fas fa-shield-alt"></i> Perlindungan Data</h5>
            NIK pasien dilindungi dan hanya ditampilkan sebagian. Hubungi administrator jika Anda memerlukan akses penuh.
        </div>
        @endif
    </div>
</div>

{{-- CONTOH 5: Modal untuk Konfirmasi Akses NIK --}}
<div class="modal fade" id="viewNikModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Konfirmasi Akses Data Sensitif
                </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Anda akan mengakses NIK lengkap pasien. Tindakan ini akan dicatat dalam audit log.</p>
                <p><strong>Pasien:</strong> {{ $pasien->nama }}</p>
                <p><strong>Alasan akses:</strong></p>
                <textarea class="form-control" id="accessReason" rows="3" 
                          placeholder="Contoh: Verifikasi data untuk pemeriksaan"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" onclick="confirmAccess()">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
// CONTOH 6: JavaScript untuk Handling Akses NIK
function showFullNik(pasienId) {
    // Tampilkan modal konfirmasi
    $('#viewNikModal').modal('show');
}

function confirmAccess() {
    var reason = $('#accessReason').val();
    
    if (!reason) {
        alert('Harap isi alasan akses');
        return;
    }
    
    // Kirim request ke backend
    $.ajax({
        url: '/api/pasien/' + {{ $pasien->id }} + '/nik-full',
        method: 'GET',
        headers: {
            'X-Access-Reason': reason
        },
        success: function(response) {
            alert('NIK Lengkap: ' + response.nik);
            $('#viewNikModal').modal('hide');
        },
        error: function(xhr) {
            alert('Error: ' + xhr.responseJSON.message);
        }
    });
}

// Copy NIK ke clipboard dengan konfirmasi
function copyNik(nik) {
    navigator.clipboard.writeText(nik).then(function() {
        // Tampilkan notifikasi
        toastr.success('NIK berhasil disalin ke clipboard');
    });
}
</script>
@stop

@section('css')
<style>
/* Styling untuk NIK display */
code {
    background-color: #f4f4f4;
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 14px;
    letter-spacing: 1px;
}

.badge-sm {
    font-size: 10px;
    padding: 2px 6px;
}
</style>
@stop
