@php
    $editing = $facility->exists;
    $pageTitle = $editing ? 'Edit Fasilitas' : 'Tambah Fasilitas';
    $imageUrl = $facility->image_path ? \App\Support\ImageStorage::url($facility->image_path) : null;
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Fasilitas / '.($editing ? 'Edit' : 'Tambah')">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-on-surface">{{ $pageTitle }}</h2>
                <p class="font-body text-body-md text-on-surface-variant">
                    @if ($editing)
                        Slug saat ini: <span class="font-label text-label-md text-on-surface">{{ $facility->slug }}</span>
                    @else
                        Slug dibuat otomatis dan unik dari nama fasilitas.
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">Nama Fasilitas <span class="text-error">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required maxlength="255" class="form-input @error('name') border-error @enderror" placeholder="Contoh: Perpustakaan Hukum">
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="category" class="form-label">Kategori</label>
                            <input id="category" name="category" type="text" value="{{ old('category', $facility->category) }}" maxlength="100" list="facility-categories" class="form-input @error('category') border-error @enderror" placeholder="Sarana Akademik">
                            <datalist id="facility-categories">
                                <option value="Sarana Akademik"></option>
                                <option value="Sarana Praktik Hukum"></option>
                                <option value="Sarana Pendukung"></option>
                                <option value="Ruang Publik"></option>
                            </datalist>
                            @error('category')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="form-label">Deskripsi Fasilitas <span class="text-error">*</span></label>
                        <textarea id="description" name="description" rows="6" required class="form-textarea @error('description') border-error @enderror" placeholder="Jelaskan fungsi, kapasitas, dan keunggulan fasilitas...">{{ old('description', $facility->description) }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-start gap-gutter-sm font-body text-body-sm text-on-surface">
                        <input type="checkbox" name="is_prominent" value="1" @checked(old('is_prominent', $facility->is_prominent)) class="mt-0.5 h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
                        <span>
                            <span class="block font-label text-label-lg text-on-surface">Jadikan Fasilitas Utama</span>
                            <span class="block text-on-surface-variant">Ditampilkan sebagai fasilitas unggulan pada bagian utama halaman Fasilitas.</span>
                        </span>
                    </label>
                </section>
            </div>

            <div class="flex flex-col gap-gutter-lg lg:col-span-4">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar Fasilitas</h3>
                    <x-admin.image-field name="image" label="Gambar" :current="$imageUrl" />
                    <div>
                        <label for="image_alt" class="form-label">Teks Alternatif Gambar</label>
                        <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $facility->image_alt) }}" maxlength="255" class="form-input @error('image_alt') border-error @enderror" placeholder="Deskripsi singkat isi gambar">
                        @error('image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
</x-admin.layout>
