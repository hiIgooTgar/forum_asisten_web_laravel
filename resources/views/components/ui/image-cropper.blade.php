@props([
    'name' => 'profile',
    'label' => 'Foto Profil',
    'required' => false,
    'aspectRatio' => 1,
    'previewSize' => '140px',
    'maxWidth' => '100%',
    'currentImage' => null,
    'defaultImage' => 'storage/profile-administrators/profile-default.jpg',
    'placeholderText' => 'Belum ada foto',
    'cropWidth' => 400,
    'cropHeight' => 400,
])

@php
    $isDefault = empty($currentImage) || str_contains($currentImage, 'profile-default.jpg');
    $imagePath = $isDefault ? asset($defaultImage) : asset('storage/' . $currentImage);
@endphp

<div class="form-group mb-3 crop-component-wrapper">
    <label class="control-label font-weight-bold">
        {{ $label }}
        @if ($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <div class="custom-file mb-2">
        <input class="form-control form-control-file crop-file-input @error($name) is-invalid @enderror" type="file"
            id="{{ $name }}_file_input" accept="image/png, image/jpeg, image/jpg, image/webp"
            data-crop-target="#{{ $name }}_base64" data-preview-target="#{{ $name }}_preview"
            data-placeholder-target="#{{ $name }}_placeholder"
            data-remove-target="#{{ $name }}_btn_remove" data-default-image="{{ asset($defaultImage) }}"
            data-aspect-ratio="{{ $aspectRatio }}" data-crop-width="{{ $cropWidth }}"
            data-crop-height="{{ $cropHeight }}">
    </div>

    <input type="hidden" name="{{ $name }}" id="{{ $name }}_base64" value="{{ old($name) }}">
    <input type="hidden" name="remove_{{ $name }}" id="{{ $name }}_is_removed" value="0">

    @error($name)
        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
    @enderror

    <div class="mt-3">
        <label class="d-block text-muted small mb-1">Preview Foto:</label>

        <div class="d-flex align-items-start flex-wrap" style="gap: 0.8rem">
            <div class="image-preview-box"
                style="--preview-size: {{ $previewSize }}; max-width: {{ $maxWidth }};">
                <img id="{{ $name }}_preview" src="{{ $imagePath }}" alt="Preview Foto"
                    style="display: block;">

                <span id="{{ $name }}_placeholder" class="text-muted small text-center px-2"
                    style="display: none;">
                    <i class="fa fa-cloud-upload fa-2x d-block mb-1 opacity-50"></i>
                    {{ $placeholderText }}
                </span>
            </div>

            <button type="button" id="{{ $name }}_btn_remove" class="btn btn-danger btn-sm crop-btn-remove"
                style="{{ $isDefault ? 'display: none;' : 'display: inline-block;' }}" data-name="{{ $name }}"
                title="Hapus / Reset Foto">
                <i class="fa fa-trash"></i> Hapus
            </button>
        </div>
    </div>
</div>
