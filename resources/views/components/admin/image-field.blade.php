@props([
    'name' => 'image',
    'label' => 'Gambar',
    'current' => null,
    'removeName' => 'remove_image',
    'hint' => 'Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.',
])

<div>
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>

    @if ($current)
        <div class="mb-gutter-sm flex flex-wrap items-center gap-gutter-md">
            <img src="{{ asset($current) }}" alt="Pratinjau {{ strtolower($label) }}" class="h-24 w-36 rounded-sm border border-outline-variant object-cover">
            <label class="flex items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant">
                <input type="checkbox" name="{{ $removeName }}" value="1" class="h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
                Hapus gambar saat ini
            </label>
        </div>
    @endif

    <input id="{{ $name }}" name="{{ $name }}" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
           class="form-input file:mr-gutter-md file:rounded-sm file:border-0 file:bg-primary file:px-gutter-md file:py-1.5 file:font-label file:text-label-md file:text-on-primary hover:file:bg-primary-container">
    <p class="form-hint">{{ $hint }}</p>
    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
