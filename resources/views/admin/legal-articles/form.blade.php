@php
    $editing = $article->exists;
    $pageTitle = $editing ? 'Edit Artikel Hukum' : 'Tambah Artikel Hukum';
    $imageUrl = $article->image_path ? \App\Support\ImageStorage::url($article->image_path) : null;
    $selectedAuthor = (string) old('user_id', $article->user_id);
    $isAdmin = auth()->user()->isAdmin();
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Artikel Hukum / '.($editing ? 'Edit' : 'Tambah')">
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
                        Slug saat ini: <span class="font-label text-label-md text-on-surface">{{ $article->slug }}</span>
                    @else
                        Slug dibuat otomatis dan unik dari judul artikel.
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.legal-articles.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Artikel' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div>
                        <label for="title" class="form-label">Judul Artikel <span class="text-error">*</span></label>
                        <input id="title" name="title" type="text" value="{{ old('title', $article->title) }}" required maxlength="255" class="form-input @error('title') border-error @enderror" placeholder="Contoh: Memahami Prinsip Negara Hukum di Indonesia">
                        @error('title')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="category" class="form-label">Kategori <span class="text-error">*</span></label>
                            <input id="category" name="category" type="text" value="{{ old('category', $article->category) }}" list="article-categories" required maxlength="100" class="form-input @error('category') border-error @enderror" placeholder="Hukum Tata Negara">
                            <datalist id="article-categories">
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}"></option>
                                @endforeach
                            </datalist>
                            @error('category')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="user_id" class="form-label">Penulis <span class="text-error">*</span></label>
                            @if ($isAdmin)
                                <select id="user_id" name="user_id" required class="form-input @error('user_id') border-error @enderror">
                                    @foreach ($authors as $author)
                                        <option value="{{ $author->id }}" @selected($selectedAuthor === (string) $author->id)>{{ $author->name }} ({{ $author->roleLabel() }})</option>
                                    @endforeach
                                </select>
                            @else
                                <input id="user_id" type="text" value="{{ $article->user?->name ?? auth()->user()->name }}" readonly class="form-input bg-surface-container-low">
                                <p class="form-hint">Penulis artikel mengikuti akun yang sedang masuk.</p>
                            @endif
                            @error('user_id')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="excerpt" class="form-label">Ringkasan (excerpt)</label>
                        <textarea id="excerpt" name="excerpt" rows="3" maxlength="1000" class="form-textarea @error('excerpt') border-error @enderror" placeholder="Ringkasan singkat artikel...">{{ old('excerpt', $article->excerpt) }}</textarea>
                        <p class="form-hint">Jika kosong, ringkasan dibuat otomatis dari isi artikel.</p>
                        @error('excerpt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="lead" class="form-label">Paragraf Pembuka (lead)</label>
                        <textarea id="lead" name="lead" rows="2" maxlength="2000" class="form-textarea @error('lead') border-error @enderror" placeholder="Kalimat pembuka halaman detail artikel...">{{ old('lead', $article->lead) }}</textarea>
                        @error('lead')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="body" class="form-label">Isi Artikel <span class="text-error">*</span></label>
                        <textarea id="body" name="body" rows="18" required class="form-textarea @error('body') border-error @enderror" placeholder="Tulis isi artikel di sini...">{{ old('body', $article->body) }}</textarea>
                        <div class="form-hint space-y-1">
                            <p>Format: <code class="rounded-sm bg-surface-container px-1">## Subjudul</code> memulai bagian baru, baris biasa menjadi paragraf, dan <code class="rounded-sm bg-surface-container px-1">&gt; Kutipan — Atribusi</code> menjadi kutipan di dalam bagian.</p>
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
                    <x-admin.status-fields :model="$article" label="Status Artikel" />
                    <label class="flex items-start gap-gutter-sm font-body text-body-sm text-on-surface">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured)) class="mt-0.5 h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
                        <span>
                            <span class="block font-label text-label-lg text-on-surface">Jadikan Artikel Pilihan</span>
                            <span class="block text-on-surface-variant">Ditampilkan pada bagian artikel pilihan di halaman publik.</span>
                        </span>
                    </label>
                </section>

                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar</h3>
                    <x-admin.image-field name="image" label="Gambar Artikel" :current="$imageUrl" />
                    <div>
                        <label for="image_alt" class="form-label">Teks Alternatif Gambar</label>
                        <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $article->image_alt) }}" maxlength="255" class="form-input @error('image_alt') border-error @enderror" placeholder="Deskripsi singkat isi gambar">
                        @error('image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
</x-admin.layout>
