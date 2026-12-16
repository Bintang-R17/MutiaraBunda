{{-- Props: $base (prefix nama route), $model, $label --}}
<div class="btn-group" role="group">
    <a href="{{ route($base . '.edit', $model) }}" class="btn btn-flat btn-flat-amber btn-sm" title="Edit">
        <i class="fas fa-edit" aria-hidden="true"></i><span class="sr-only">Edit {{ $label }}</span>
    </a>
    <form action="{{ route($base . '.toggle-active', $model) }}" method="POST" class="d-inline">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-toggle btn-sm"
                aria-pressed="{{ $model->is_active ? 'true' : 'false' }}"
                title="{{ $model->is_active ? 'Sembunyikan' : 'Tampilkan' }}">
            <i class="fas fa-{{ $model->is_active ? 'toggle-off' : 'toggle-on' }}" aria-hidden="true"></i>
            <span class="sr-only">{{ $model->is_active ? 'Sembunyikan' : 'Tampilkan' }} {{ $label }}</span>
        </button>
    </form>
    <form action="{{ route($base . '.destroy', $model) }}" method="POST" class="d-inline"
          data-confirm="Hapus {{ $label }}? Tindakan ini tidak bisa dibatalkan." data-loading>
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-flat btn-flat-danger btn-sm" title="Hapus">
            <i class="fas fa-trash" aria-hidden="true"></i><span class="sr-only">Hapus {{ $label }}</span>
        </button>
    </form>
</div>
