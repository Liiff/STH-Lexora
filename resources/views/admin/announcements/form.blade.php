@php
    $editing = $announcement->exists;
    $pageTitle = $editing ? 'Edit Pengumuman' : 'Tambah Pengumuman';
    $imageUrl = $announcement->image_path ? \App\Support\ImageStorage::url($announcement->image_path) : null;
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Pengumuman / '.($editing ? 'Edit' : 'Tambah')">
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
                        Slug saat ini: <span class="font-label text-label-md text-on-surface">{{ $announcement->slug }}</span>
                    @else
                        Slug dibuat otomatis dan unik dari judul pengumuman.
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div>
                        <label for="title" class="form-label">Judul Pengumuman <span class="text-error">*</span></label>
                        <input id="title" name="title" type="text" value="{{ old('title', $announcement->title) }}" required maxlength="255" class="form-input @error('title') border-error @enderror" placeholder="Contoh: Jadwal Ujian Akhir Semester Ganjil">
                        @error('title')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="form-label">Kategori</label>
                        <input id="category" name="category" type="text" value="{{ old('category', $announcement->category) }}" list="announcement-categories" maxlength="100" class="form-input @error('category') border-error @enderror" placeholder="Pengumuman">
                        <datalist id="announcement-categories">
                            <option value="Pengumuman"></option>
                            <option value="Akademik"></option>
                            <option value="Seleksi Mahasiswa Baru"></option>
                            <option value="Beasiswa"></option>
                            <option value="Jurnal"></option>
                        </datalist>
                        @error('category')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="excerpt" class="form-label">Ringkasan (excerpt)</label>
                        <textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" class="form-textarea @error('excerpt') border-error @enderror" placeholder="Ringkasan singkat pengumuman...">{{ old('excerpt', $announcement->excerpt) }}</textarea>
                        <p class="form-hint">Jika kosong, ringkasan dibuat otomatis dari isi pengumuman.</p>
                        @error('excerpt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="body" class="form-label">Isi Pengumuman <span class="text-error">*</span></label>
                        <textarea id="body" name="body" rows="16" required class="form-textarea @error('body') border-error @enderror" placeholder="Tulis isi pengumuman di sini...">{{ old('body', $announcement->body) }}</textarea>
                        <p class="form-hint">Format: baris biasa menjadi paragraf, <code class="rounded-sm bg-surface-container px-1">## Subjudul</code> menjadi subjudul, dan <code class="rounded-sm bg-surface-container px-1">&gt; Kutipan — Atribusi</code> menjadi kutipan.</p>
                        @error('body')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="flex flex-col gap-gutter-lg lg:col-span-4">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Publikasi</h3>
                    <x-admin.status-fields :model="$announcement" />
                </section>

                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar</h3>
                    <x-admin.image-field name="image" label="Gambar Pengumuman" :current="$imageUrl" />
                    <div>
                        <label for="image_alt" class="form-label">Teks Alternatif Gambar</label>
                        <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $announcement->image_alt) }}" maxlength="255" class="form-input @error('image_alt') border-error @enderror" placeholder="Deskripsi singkat isi gambar">
                        @error('image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
</x-admin.layout>
