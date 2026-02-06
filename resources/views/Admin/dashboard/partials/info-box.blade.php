{{-- Info Boxes Section --}}
<div class="row">
    @php
    $boxes = [
        ['info', 'notes-medical', $pemeriksaanHariIni, 'Pemeriksaan Hari Ini'],
        ['success', 'user', $pasienHariIni, 'Pasien Hari Ini'],
        ['warning', 'money-bill', $pendapatanHariIni, 'Pendapatan Hari Ini', 'Rp '],
        ['danger', 'clock', $pemeriksaanPending, 'Pending'],
    ];
    @endphp

    @foreach($boxes as $b)
    <div class="col-md-3 col-6">
        <div class="small-box bg-{{ $b[0] }}">
            <div class="inner">
                <h3>{{ $b[4] ?? '' }}{{ number_format($b[2]) }}</h3>
                <p>{{ $b[3] }}</p>
            </div>
            <div class="icon"><i class="fas fa-{{ $b[1] }}"></i></div>
        </div>
    </div>
    @endforeach
</div>