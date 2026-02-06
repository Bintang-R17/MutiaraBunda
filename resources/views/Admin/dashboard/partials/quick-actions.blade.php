{{-- Quick Action Buttons --}}
<div class="mb-3">
    <a href="{{ route('pemeriksaan.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Pemeriksaan
    </a>
    <a href="{{ route('pemeriksaan.index') }}" class="btn btn-warning">
        <i class="fas fa-clock"></i> Pending
    </a>
    <a href="{{ route('pasien.index') }}" class="btn btn-info">
        <i class="fas fa-users"></i> Pasien
    </a>
</div>