@php
    $editing = $program->exists;
    $pageTitle = $editing ? 'Edit Program Studi' : 'Tambah Program Studi';
    $imageUrl = $program->image_path ? \App\Support\ImageStorage::url($program->image_path) : null;
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Program Studi / '.($editing ? 'Edit' : 'Tambah')">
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
                        Slug saat ini: <span class="font-label text-label-md text-on-surface">{{ $program->slug }}</span>
                    @else
                        Slug dibuat otomatis dan unik dari nama program studi.
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.study-programs.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">Nama Program Studi <span class="text-error">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required maxlength="255" class="form-input @error('name') border-error @enderror" placeholder="Contoh: Magister Hukum">
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="degree" class="form-label">Jenjang / Gelar <span class="text-error">*</span></label>
                            <input id="degree" name="degree" type="text" value="{{ old('degree', $program->degree) }}" required maxlength="150" class="form-input @error('degree') border-error @enderror" placeholder="Contoh: Magister (M.H.)">
                            @error('degree')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="description" class="form-label">Deskripsi Singkat <span class="text-error">*</span></label>
                        <textarea id="description" name="description" rows="4" required class="form-textarea @error('description') border-error @enderror" placeholder="Deskripsi ringkas program studi untuk kartu dan halaman daftar...">{{ old('description', $program->description) }}</textarea>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hero_description" class="form-label">Deskripsi Hero Halaman Detail</label>
                        <textarea id="hero_description" name="hero_description" rows="3" maxlength="2000" class="form-textarea @error('hero_description') border-error @enderror" placeholder="Paragraf pengantar pada bagian hero halaman detail program studi...">{{ old('hero_description', $program->hero_description) }}</textarea>
                        <p class="form-hint">Jika kosong, deskripsi singkat digunakan sebagai deskripsi hero.</p>
                        @error('hero_description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                @if ($editing)
                    <section class="admin-card flex items-start gap-gutter-sm p-gutter-md">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-lg text-gold-text" aria-hidden="true">info</span>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Konten rinci halaman detail (bidang pembelajaran, kompetensi lulusan, prospek karier, dan fakta program) tetap dipertahankan. Perubahan pada formulir ini memperbarui identitas dan deskripsi program.
                        </p>
                    </section>
                @endif
            </div>

            <div class="flex flex-col gap-gutter-lg lg:col-span-4">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar Program Studi</h3>
                    <x-admin.image-field name="image" label="Gambar" :current="$imageUrl" />
                    <div>
                        <label for="image_alt" class="form-label">Teks Alternatif Gambar</label>
                        <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $program->image_alt) }}" maxlength="255" class="form-input @error('image_alt') border-error @enderror" placeholder="Deskripsi singkat isi gambar">
                        @error('image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
</x-admin.layout>
