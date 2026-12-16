{{--
    Field unggah foto yang seragam untuk semua modul landing page.
    Props: $name, $label, $path (nilai lama di DB), optional $required, $help, $removable (default true)
--}}
@php
    $fieldId = 'field_' . $name;
    $currentUrl = \App\Support\Media::url($path ?? null);
    $isRequired = ($required ?? false) && ! $currentUrl;
    $canRemove = ($removable ?? true) && $currentUrl;
@endphp
<div class="form-group image-field" data-image-field>
    <label for="{{ $fieldId }}">{{ $label }} @if($isRequired)<span class="text-danger">*</span>@endif</label>

    <div class="image-field__preview {{ $currentUrl ? '' : 'is-empty' }}">
        <img src="{{ $currentUrl }}" alt="" data-preview @if(! $currentUrl) hidden @endif>
        <span class="image-field__placeholder" data-placeholder @if($currentUrl) hidden @endif>
            <i class="far fa-image" aria-hidden="true"></i> Belum ada foto
        </span>
    </div>

    <div class="custom-file mt-2">
        <input type="file" class="custom-file-input @error($name) is-invalid @enderror" id="{{ $fieldId }}" name="{{ $name }}"
               accept="image/jpeg,image/png,image/webp" @if($isRequired) required @endif>
        <label class="custom-file-label" for="{{ $fieldId }}" data-browse="Pilih">{{ $currentUrl ? 'Ganti foto…' : 'Pilih foto…' }}</label>
        @error($name)
        <span class="invalid-feedback d-block">{{ $message }}</span>
        @enderror
    </div>
    <small class="form-text text-muted">{{ $help ?? 'JPG, PNG, atau WebP, maksimal 4 MB.' }}</small>

    @if($canRemove)
    <div class="custom-control custom-checkbox mt-1">
        <input type="checkbox" class="custom-control-input" id="remove_{{ $name }}" name="remove_{{ $name }}" value="1" data-remove>
        <label class="custom-control-label text-danger" for="remove_{{ $name }}">Hapus foto ini</label>
    </div>
    @endif
</div>

@once
@push('css')
<style>
    .image-field__preview { position: relative; display: flex; align-items: center; justify-content: center; aspect-ratio: 4 / 3; max-width: 320px; border-radius: 10px; overflow: hidden; border: 1px solid #e3e8ec; background: #f4f7f8; }
    .image-field__preview img { width: 100%; height: 100%; object-fit: cover; }
    .image-field__preview.is-removed img { opacity: .3; filter: grayscale(1); }
    .image-field__placeholder { color: #8a979e; font-size: .9rem; }
</style>
@endpush
@push('js')
<script>
document.querySelectorAll('[data-image-field]').forEach(function (field) {
    var input = field.querySelector('input[type=file]');
    var label = field.querySelector('.custom-file-label');
    var img = field.querySelector('[data-preview]');
    var placeholder = field.querySelector('[data-placeholder]');
    var box = field.querySelector('.image-field__preview');
    var remove = field.querySelector('[data-remove]');

    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) return;
        label.textContent = file.name;
        img.src = URL.createObjectURL(file);
        img.hidden = false;
        placeholder.hidden = true;
        box.classList.remove('is-empty', 'is-removed');
        if (remove) remove.checked = false;
    });

    if (remove) {
        remove.addEventListener('change', function () {
            box.classList.toggle('is-removed', remove.checked);
        });
    }
});
</script>
@endpush
@endonce
