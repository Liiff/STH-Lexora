@php
    $editing = $service->exists;
    $pageTitle = $editing ? 'Edit Layanan Bantuan Hukum' : 'Tambah Layanan Bantuan Hukum';
    $imageUrl = $service->image_path ? \App\Support\ImageStorage::url($service->image_path) : null;
    $iconOptions = ['gavel', 'balance', 'handshake', 'menu_book', 'school', 'groups', 'contract', 'family_restroom', 'work', 'real_estate_agent'];
@endphp

<x-admin.layout :title="$pageTitle" :breadcrumb="'Admin / Layanan Bantuan Hukum / '.($editing ? 'Edit' : 'Tambah')">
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
                        Slug saat ini: <span class="font-label text-label-md text-on-surface">{{ $service->slug }}</span>
                    @else
                        Slug dibuat otomatis dan unik dari nama layanan.
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('admin.legal-services.index') }}" class="btn-secondary">Batal</a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>{{ $editing ? 'Simpan Perubahan' : 'Simpan Layanan' }}</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label for="name" class="form-label">Nama Layanan <span class="text-error">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name', $service->name) }}" required maxlength="255" class="form-input @error('name') border-error @enderror" placeholder="Contoh: Konsultasi Hukum Perdata">
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="icon" class="form-label">Ikon</label>
                            <input id="icon" name="icon" type="text" value="{{ old('icon', $service->icon ?: 'gavel') }}" list="service-icons" maxlength="100" pattern="[a-z0-9_]+" class="form-input @error('icon') border-error @enderror">
                            <datalist id="service-icons">
                                @foreach ($iconOptions as $icon)
                                    <option value="{{ $icon }}"></option>
                                @endforeach
                            </datalist>
                            @error('icon')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="short_description" class="form-label">Deskripsi Singkat (kartu layanan)</label>
                        <textarea id="short_description" name="short_description" rows="2" maxlength="1000" class="form-textarea @error('short_description') border-error @enderror" placeholder="Ringkasan satu-dua kalimat untuk kartu layanan...">{{ old('short_description', $service->short_description) }}</textarea>
                        <p class="form-hint">Jika kosong, diambil otomatis dari paragraf pertama deskripsi.</p>
                        @error('short_description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hero_description" class="form-label">Deskripsi Hero Halaman Detail</label>
                        <textarea id="hero_description" name="hero_description" rows="2" maxlength="2000" class="form-textarea @error('hero_description') border-error @enderror" placeholder="Paragraf pengantar halaman detail layanan...">{{ old('hero_description', $service->hero_description) }}</textarea>
                        @error('hero_description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="form-label">Deskripsi Lengkap <span class="text-error">*</span></label>
                        <textarea id="description" name="description" rows="7" required class="form-textarea @error('description') border-error @enderror" placeholder="Pisahkan paragraf dengan baris kosong...">{{ old('description', $service->description) }}</textarea>
                        <p class="form-hint">Pisahkan setiap paragraf dengan satu baris kosong.</p>
                        @error('description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="admin-card flex flex-col gap-gutter-lg p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Rincian Layanan</h3>

                    <div class="grid grid-cols-1 gap-gutter-lg sm:grid-cols-2">
                        <div>
                            <label for="scope" class="form-label">Ruang Lingkup Layanan</label>
                            <textarea id="scope" name="scope" rows="6" class="form-textarea @error('scope') border-error @enderror" placeholder="Intro: Cakupan layanan yang dapat diberikan antara lain:&#10;Konsultasi hukum perdata&#10;Penelaahan dokumen perjanjian">{{ old('scope', $service->scope) }}</textarea>
                            <p class="form-hint">Opsional diawali baris <code class="rounded-sm bg-surface-container px-1">Intro: ...</code>, lalu satu item per baris.</p>
                            @error('scope')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="requirements" class="form-label">Persyaratan</label>
                            <textarea id="requirements" name="requirements" rows="6" class="form-textarea @error('requirements') border-error @enderror" placeholder="Intro: Dokumen yang perlu disiapkan pemohon:&#10;Fotokopi KTP&#10;Ringkasan kronologi perkara">{{ old('requirements', $service->requirements) }}</textarea>
                            <p class="form-hint">Format sama: baris <code class="rounded-sm bg-surface-container px-1">Intro: ...</code> opsional, lalu satu persyaratan per baris.</p>
                            @error('requirements')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="schedule" class="form-label">Jadwal Layanan</label>
                            <textarea id="schedule" name="schedule" rows="6" class="form-textarea @error('schedule') border-error @enderror" placeholder="Hari: Senin – Jumat&#10;Jam: 09.00 – 15.00 WIB&#10;Catatan: Layanan tutup pada hari libur nasional.">{{ old('schedule', $service->schedule) }}</textarea>
                            <p class="form-hint">Satu baris <code class="rounded-sm bg-surface-container px-1">Label: Nilai</code> per baris; baris <code class="rounded-sm bg-surface-container px-1">Catatan: ...</code> menjadi catatan jadwal.</p>
                            @error('schedule')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact" class="form-label">Kontak Layanan</label>
                            <textarea id="contact" name="contact" rows="6" class="form-textarea @error('contact') border-error @enderror" placeholder="Koordinator Layanan Bantuan Hukum&#10;+62 21 720 4810&#10;bantuanhukum@sthlexora.ac.id">{{ old('contact', $service->contact) }}</textarea>
                            <p class="form-hint">Tiga baris: nama narahubung, nomor telepon, dan alamat email.</p>
                            @error('contact')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="notes" class="form-label">Catatan Tambahan</label>
                        <textarea id="notes" name="notes" rows="3" class="form-textarea @error('notes') border-error @enderror" placeholder="Satu catatan per baris...">{{ old('notes', $service->notes) }}</textarea>
                        <p class="form-hint">Satu catatan per baris, ditampilkan di bagian bawah halaman detail layanan.</p>
                        @error('notes')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="flex flex-col gap-gutter-lg lg:col-span-4">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Status Layanan</h3>
                    <label class="flex items-start gap-gutter-sm font-body text-body-sm text-on-surface">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true)) class="mt-0.5 h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
                        <span>
                            <span class="block font-label text-label-lg text-on-surface">Layanan Aktif</span>
                            <span class="block text-on-surface-variant">Hanya layanan aktif yang tampil di halaman publik. Nonaktifkan untuk menyembunyikan tanpa menghapus.</span>
                        </span>
                    </label>
                </section>

                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar Layanan</h3>
                    <x-admin.image-field name="image" label="Gambar" :current="$imageUrl" />
                    <div>
                        <label for="image_alt" class="form-label">Teks Alternatif Gambar</label>
                        <input id="image_alt" name="image_alt" type="text" value="{{ old('image_alt', $service->image_alt) }}" maxlength="255" class="form-input @error('image_alt') border-error @enderror" placeholder="Deskripsi singkat isi gambar">
                        @error('image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>
        </div>
    </form>
</x-admin.layout>
