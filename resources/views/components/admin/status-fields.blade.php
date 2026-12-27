@props([
    'model',
    'label' => 'Status Publikasi',
    'publishedAt' => null,
])

@php
    $currentStatus = old('status', $publishedAt ?? ($model->published_at ? 'published' : 'draft'));
    $publishedValue = old('published_at', $model->published_at ? $model->published_at->format('Y-m-d\TH:i') : '');
@endphp

<div>
    <label for="status" class="form-label">{{ $label }} <span class="text-error">*</span></label>
    <select id="status" name="status" required class="form-input @error('status') border-error @enderror">
        <option value="draft" @selected($currentStatus === 'draft')>Draf — belum tampil di situs publik</option>
        <option value="published" @selected($currentStatus === 'published')>Terbit — tampil di situs publik</option>
    </select>
    @error('status')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="published_at" class="form-label">Tanggal Terbit</label>
    <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedValue }}" class="form-input @error('published_at') border-error @enderror">
    <p class="form-hint">Kosongkan untuk memakai waktu saat ini ketika status Terbit. Status Draf selalu menyembunyikan konten dari publik.</p>
    @error('published_at')
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
