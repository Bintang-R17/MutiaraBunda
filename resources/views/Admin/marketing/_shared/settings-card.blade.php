{{-- Props: $model, optional $order (tampilkan field urutan, default true) --}}
<div class="card card-primary">
    <div class="card-header"><h3 class="card-title">Pengaturan</h3></div>
    <div class="card-body">
        @if($order ?? true)
        <div class="form-group">
            <label for="display_order">Urutan tampilan</label>
            <input type="number" class="form-control @error('display_order') is-invalid @enderror"
                   id="display_order" name="display_order" min="0"
                   value="{{ old('display_order', $model->display_order ?? 0) }}">
            <small class="form-text text-muted">Angka kecil tampil lebih dulu.</small>
            @error('display_order')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        @endif
        <div class="custom-control custom-switch">
            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                   {{ old('is_active', $model->is_active) ? 'checked' : '' }}>
            <label class="custom-control-label" for="is_active">Tampilkan di landing page</label>
        </div>
    </div>
</div>
