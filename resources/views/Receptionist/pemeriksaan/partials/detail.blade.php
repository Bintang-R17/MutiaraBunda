@php
    $visit = $visit ?? $pemeriksaan->visit;
    $jenis = $visit->jenis_kunjungan ?? null;

    if (!isset($visitRecord)) {
        $visitRecord = $visit ? match ($jenis) {
            'hamil' => $visit->pregnancyRecord,
            'anak' => $visit->childRecord,
            'imunisasi' => $visit->immunizationRecords->first(),
            'umum' => $visit->generalRecord,
            'kb' => $visit->kbRecord,
            default => null,
        } : null;
    }

    $immunizationRecords = $immunizationRecords ?? ($visit?->immunizationRecords ?? collect());

    $jenisLabels = [
        'hamil' => 'Ibu Hamil',
        'anak' => 'Anak',
        'imunisasi' => 'Imunisasi',
        'umum' => 'Umum',
        'kb' => 'KB',
    ];

    $jenisLabel = $jenisLabels[$jenis] ?? 'Pemeriksaan';
    $tanggalPeriksa = $pemeriksaan->tanggal_periksa
        ? \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)
        : null;
@endphp

{{-- VITAL SIGNS --}}
<div class="row mb-3">
    <div class="col-md-3 col-6 mb-2">
        <div class="border rounded p-3 h-100 bg-white">
            <div class="text-uppercase text-muted small mb-1" style="font-size: 11px; letter-spacing: .5px;">Tensi</div>
            <div class="font-weight-bold" style="font-size: 1.35rem;">{{ $pemeriksaan->tensi ?: 'N/A' }}</div>
            <div class="text-muted small">mmHg</div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-2">
        <div class="border rounded p-3 h-100 bg-white">
            <div class="text-uppercase text-muted small mb-1" style="font-size: 11px; letter-spacing: .5px;">Suhu</div>
            <div class="font-weight-bold" style="font-size: 1.35rem; color: {{ $pemeriksaan->suhu >= 38 ? '#ef4444' : 'inherit' }};">
                {{ $pemeriksaan->suhu ?: 'N/A' }}
            </div>
            <div class="text-muted small">&deg;C</div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-2">
        <div class="border rounded p-3 h-100 bg-white">
            <div class="text-uppercase text-muted small mb-1" style="font-size: 11px; letter-spacing: .5px;">Tinggi</div>
            <div class="font-weight-bold" style="font-size: 1.35rem;">{{ $pemeriksaan->tinggi_badan ?: 'N/A' }}</div>
            <div class="text-muted small">cm</div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-2">
        <div class="border rounded p-3 h-100 bg-white">
            <div class="text-uppercase text-muted small mb-1" style="font-size: 11px; letter-spacing: .5px;">Berat</div>
            <div class="font-weight-bold" style="font-size: 1.35rem;">{{ $pemeriksaan->berat_badan ?: 'N/A' }}</div>
            <div class="text-muted small">kg</div>
        </div>
    </div>
</div>

{{-- DATA INTI PEMERIKSAAN --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <i class="fas fa-clipboard-list text-muted"></i> Data Pemeriksaan
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="text-muted small mb-1">Tanggal Pemeriksaan</div>
                <div class="font-weight-semibold">
                    {{ $tanggalPeriksa ? $tanggalPeriksa->format('d F Y, H:i') . ' WIB' : '-' }}
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-muted small mb-1">Jenis Kunjungan</div>
                <div><span class="badge badge-info">{{ $jenisLabel }}</span></div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-muted small mb-1">Nama Pemeriksa</div>
                <div class="font-weight-semibold">{{ $pemeriksaan->nama_pemeriksa ?: '-' }}</div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-muted small mb-1">Status</div>
                <div>
                    @if($pemeriksaan->status === 'completed')
                        <span class="badge badge-success"><i class="fas fa-check-circle"></i> Completed</span>
                    @else
                        <span class="badge badge-secondary"><i class="fas fa-clock"></i> Pending</span>
                    @endif
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-muted small mb-1">Total Biaya</div>
                <div class="font-weight-bold" style="color: #147d73;">
                    Rp {{ number_format($pemeriksaan->total_harga ?? 0, 0, ',', '.') }}
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-muted small mb-1">ID Pemeriksaan</div>
                <div class="font-weight-semibold"><code>{{ $pemeriksaan->id_pemeriksaan }}</code></div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">Diagnosa</div>
                <div class="bg-light rounded p-2">{{ $pemeriksaan->diagnosa ?: '-' }}</div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">Tindakan</div>
                <div class="bg-light rounded p-2">{{ $pemeriksaan->tindakan ?: '-' }}</div>
            </div>
            @if($visit)
                <div class="col-md-4 mb-3">
                    <div class="text-muted small mb-1">Waktu Datang</div>
                    <div class="font-weight-semibold">{{ $visit->waktu_datang?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="text-muted small mb-1">Waktu Selesai</div>
                    <div class="font-weight-semibold">{{ $visit->waktu_selesai?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="text-muted small mb-1">Bidan/Petugas</div>
                    <div class="font-weight-semibold">{{ $visit->bidan?->name ?? $visit->bidan?->username ?? '-' }}</div>
                </div>
                @if($visit->catatan_singkat)
                    <div class="col-12 mb-0">
                        <div class="text-muted small mb-1">Catatan Kunjungan</div>
                        <div class="bg-light rounded p-2">{{ $visit->catatan_singkat }}</div>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>

{{-- DATA SPESIFIK PER JENIS KUNJUNGAN --}}
@if($visit && ($visitRecord || $immunizationRecords->isNotEmpty()))
    @if($jenis === 'hamil')
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <i class="fas fa-heart"></i> Data Pemeriksaan Kehamilan (ANC)
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">Kunjungan Ke-</div>
                        <div class="font-weight-bold">{{ $visitRecord->kunjungan_ke ?: '-' }}</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">GPA</div>
                        <div class="font-weight-bold">{{ $visitRecord->gpa ?: '-' }}</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">Usia Kehamilan</div>
                        <div class="font-weight-bold">{{ $visitRecord->usia_kehamilan ? $visitRecord->usia_kehamilan . ' minggu' : '-' }}</div>
                        <div class="text-muted small">{{ $visitRecord->usia_kehamilan ? $visitRecord->trimester_text : '' }}</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">Tekanan Darah</div>
                        <div class="font-weight-bold">{{ $visitRecord->tekanan_darah ?: '-' }}</div>
                        <div class="text-muted small">mmHg</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">Berat Badan</div>
                        <div class="font-weight-bold">{{ $visitRecord->berat_badan ? $visitRecord->berat_badan . ' kg' : '-' }}</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">LILA</div>
                        <div class="font-weight-bold">{{ $visitRecord->lila ? $visitRecord->lila . ' cm' : '-' }}</div>
                        <div class="text-muted small">{{ $visitRecord->status_gizi }}</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">Tinggi Fundus</div>
                        <div class="font-weight-bold">{{ $visitRecord->tinggi_fundus ? $visitRecord->tinggi_fundus . ' cm' : '-' }}</div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="text-muted small mb-1">DJJ</div>
                        <div class="font-weight-bold">{{ $visitRecord->djj ? $visitRecord->djj . ' bpm' : '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">HPHT</div>
                        <div class="font-weight-semibold">{{ $visitRecord->hpht?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">HPL</div>
                        <div class="font-weight-semibold">{{ $visitRecord->hpl?->format('d/m/Y') ?? '-' }}</div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="text-muted small mb-1">Keluhan Utama</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->keluhan_utama ?: '-' }}</div>
                    </div>
                    <div class="col-12 mb-0">
                        <div class="text-muted small mb-1">Tindakan & Saran</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->tindakan_saran ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($jenis === 'anak')
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header text-white" style="background-color: #147d73;">
                <h3 class="card-title font-weight-semibold mb-0">
                    <i class="fas fa-child"></i> Data Pemeriksaan Anak
                </h3>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <strong>Umur Anak:</strong> {{ $pemeriksaan->pasien?->umur_lengkap ?? '-' }}
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small mb-1">Berat Badan</div>
                        <div class="font-weight-bold">{{ $visitRecord->berat_badan ? $visitRecord->berat_badan . ' kg' : '-' }}</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small mb-1">Tinggi Badan</div>
                        <div class="font-weight-bold">{{ $visitRecord->tinggi_badan ? $visitRecord->tinggi_badan . ' cm' : '-' }}</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small mb-1">Suhu Tubuh</div>
                        <div class="font-weight-bold" style="color: {{ $visitRecord->isDemam() ? '#ef4444' : 'inherit' }};">
                            {{ $visitRecord->suhu_tubuh ? $visitRecord->suhu_tubuh . ' °C' : '-' }}
                        </div>
                        @if($visitRecord->isDemam())
                            <span class="badge badge-warning">Demam</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @elseif($jenis === 'imunisasi')
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-success text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <i class="fas fa-shield-alt"></i> Data Imunisasi
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Jenis Vaksin</th>
                                <th width="90">Dosis</th>
                                <th>Lokasi Suntik</th>
                                <th>Catatan & Reaksi</th>
                                <th width="130" class="text-right">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($immunizationRecords as $index => $record)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-weight-semibold">{{ $record->jenis_imunisasi ?: '-' }}</td>
                                    <td>Ke-{{ $record->dosis_ke ?: '-' }}</td>
                                    <td>{{ $record->lokasi_suntik ?: '-' }}</td>
                                    <td>{{ $record->catatan_reaksi ?: '-' }}</td>
                                    <td class="text-right">Rp {{ number_format((float) ($record->harga ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-right">Total Vaksin</th>
                                <th class="text-right">Rp {{ number_format((float) $immunizationRecords->sum('harga'), 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @elseif($jenis === 'kb')
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-info text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <i class="fas fa-venus"></i> Data Pelayanan KB
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small mb-1">Metode KB</div>
                        <div class="font-weight-bold">{{ $visitRecord->metode_kb ?: '-' }}</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="text-muted small mb-1">Jenis Detail</div>
                        <div class="font-weight-bold">{{ $visitRecord->jenis_detail ?: '-' }}</div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-muted small mb-1">Anak Laki-laki</div>
                        <div class="font-weight-bold">{{ $visitRecord->jumlah_anak_laki ?? 0 }}</div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="text-muted small mb-1">Anak Perempuan</div>
                        <div class="font-weight-bold">{{ $visitRecord->jumlah_anak_perempuan ?? 0 }}</div>
                    </div>
                    <div class="col-12 mb-0">
                        <div class="text-muted small mb-1">Catatan</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->catatan ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($jenis === 'umum')
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-secondary text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <i class="fas fa-stethoscope"></i> Data Kunjungan Umum
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">Keluhan</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->keluhan ?: '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">Pemeriksaan Singkat</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->pemeriksaan_singkat ?: '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">Tindakan</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->tindakan ?: '-' }}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="text-muted small mb-1">Saran</div>
                        <div class="bg-light rounded p-2">{{ $visitRecord->saran ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@else
    <div class="alert alert-light border mb-3">
        <i class="fas fa-info-circle text-muted"></i>
        Detail data kunjungan ({{ $jenisLabel }}) tidak tersedia untuk pemeriksaan ini.
    </div>
@endif

{{-- OBAT YANG DIBERIKAN --}}
<div class="card border-0 shadow-sm mb-0">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <i class="fas fa-pills text-muted"></i> Obat yang Diberikan
        </h3>
    </div>
    <div class="card-body p-0">
        @if($pemeriksaan->obatPemeriksaan && $pemeriksaan->obatPemeriksaan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Obat</th>
                            <th width="120">Jumlah</th>
                            <th width="150">Harga Satuan</th>
                            <th width="150">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemeriksaan->obatPemeriksaan as $index => $item)
                            @php
                                $obat = $item->obat;
                                $hargaSatuan = (float) ($obat->harga ?? 0);
                                $subtotal = $item->subtotal ?? ($item->jumlah * $hargaSatuan);
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $obat->nama ?? '-' }}</strong>
                                    @if($obat->jenis_obat ?? null)
                                        <br><small class="text-muted">{{ $obat->jenis_obat }}</small>
                                    @endif
                                </td>
                                <td>{{ $item->jumlah ?? 0 }}</td>
                                <td>Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</td>
                                <td class="font-weight-semibold">Rp {{ number_format((float) $subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-muted py-4">
                <i class="fas fa-pills fa-2x mb-2"></i>
                <p class="mb-0">Tidak ada obat yang diberikan</p>
            </div>
        @endif
    </div>
</div>
