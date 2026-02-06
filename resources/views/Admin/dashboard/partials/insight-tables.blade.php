{{-- Insights Tables Section --}}
<div class="row">
    @include('Admin.dashboard.partials.table', [
        'title' => 'Diagnosa Terbanyak',
        'data' => $diagnosaTerbanyak,
        'field' => 'diagnosa'
    ])
    @include('Admin.dashboard.partials.table', [
        'title' => 'Obat Terbanyak',
        'data' => $obatTerbanyak,
        'field' => 'obat_id'
    ])
    @include('Admin.dashboard.partials.table', [
        'title' => 'Pemeriksa Aktif',
        'data' => $pemeriksaAktif,
        'field' => 'nama_pemeriksa'
    ])
</div>