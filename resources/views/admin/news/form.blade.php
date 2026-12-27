@php
    $editing = $news->exists;
    $pageTitle = $editing ? 'Edit Berita' : 'Tambah Berita';
    $imageUrl = $news->image_path ? \App\Support\ImageStorage::url($news->image_path) : null;
    $currentStatus = old('status', $news->published_at ? 'published' : 'draft');
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Berita / '.($editing ? 'Edit' : 'Tambah')">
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
                        Slug saat ini: <span class="font-label text-label-md text-on-surface">{{ $news->slug }}</span>
                    @else
                        Slug dibuat otomatis dan unik dari judul berita.
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.news.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Berita' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div>
                        <label for="title" class="form-label">Judul Berita <span class="text-error">*</span></label>
                        <input id="title" name="title" type="text" value="{{ old('title', $news->title) }}" required maxlength="255" class="form-input @error('title') border-error @enderror" placeholder="Contoh: Simposium Hukum Konstitusi Asia Tenggara 2026">
                        @error('title')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="form-label">Kategori</label>
                        <input id="category" name="category" type="text" value="{{ old('category', $news->category) }}" list="news-categories" maxlength="100" class="form-input @error('category') border-error @enderror" placeholder="Berita Kampus">
                        <datalist id="news-categories">
                            <option value="Berita Kampus"></option>
                            <option value="Prestasi"></option>
                            <option value="Kerja Sama"></option>
                            <option value="Akademik"></option>
                            <option value="Pengabdian"></option>
                        </datalist>
                        @error('category')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="excerpt" class="form-label">Ringkasan (excerpt)</label>
                        <textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" class="form-textarea @error('excerpt') border-error @enderror" placeholder="Ringkasan singkat untuk kartu berita...">{{ old('excerpt', $news->excerpt) }}</textarea>
                        <p class="form-hint">Jika kosong, ringkasan dibuat otomatis dari isi berita.</p>
                        @error('excerpt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lead" class="form-label">Paragraf Pembuka (lead)</label>
                        <textarea id="lead" name="lead" rows="2" maxlength="2000" class="form-textarea @error('lead') border-error @enderror" placeholder="Kalimat pembuka halaman detail berita...">{{ old('lead', $news->lead) }}</textarea>
                        @error('lead')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="body" class="form-label">Isi Berita <span class="text-error">*</span></label>
                        <textarea id="body" name="body" rows="16" required class="form-textarea font-body @error('body') border-error @enderror" placeholder="Tulis isi berita di sini...">{{ old('body', $news->body) }}</textarea>
                        <div class="form-hint space-y-1">
                            <p>Format penulisan: baris biasa menjadi paragraf, <code class="rounded-sm bg-surface-container px-1">## Subjudul</code> menjadi subjudul, dan <code class="rounded-sm bg-surface-container px-1">&gt; Kutipan — Atribusi</code> menjadi kutipan.</p>
                        </div>
                        @error('body')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="flex flex-col gap-gutter-lg lg:col-span-4">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Publikasi</h3>
                    <x-admin.status-fields :model="$news" />
                    <label class="flex items-start gap-gutter-sm font-body text-body-sm text-on-surface">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $news->is_featured)) class="mt-0.5 h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
                        <span>
                            <span class="block font-label text-label-lg text-on-surface">Jadikan Berita Utama</span>
                            <span class="block text-on-surface-variant">Ditampilkan sebagai headline di beranda dan halaman berita.</span>
                        </span>
                    </label>
                </section>

                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar &amp; Keterangan</h3>
                    <x-admin.image-field name="image" label="Gambar Berita" :current="$imageUrl" />
                    <div>
                        <label for="image_alt" class="form-label">Teks Alternatif Gambar</label>
                        <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $news->image_alt) }}" maxlength="255" class="form-input @error('image_alt') border-error @enderror" placeholder="Deskripsi singkat isi gambar">
                        @error('image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="caption" class="form-label">Keterangan Gambar (caption)</label>
                        <input id="caption" name="caption" type="text" value="{{ old('caption', $news->caption) }}" maxlength="500" class="form-input @error('caption') border-error @enderror">
                        @error('caption')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
</x-admin.layout>
