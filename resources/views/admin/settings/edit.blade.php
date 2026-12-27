@php
    $heroImage = \App\Support\ImageStorage::url($hero['image'] ?? null);
    $welcomeImage = \App\Support\ImageStorage::url($welcome['image'] ?? null);
@endphp

<x-admin.layout title="Pengaturan Website" breadcrumb="Admin / Pengaturan / Website">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-lg">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-on-surface">Pengaturan Website</h2>
                <p class="font-body text-body-md text-on-surface-variant">Kelola konten utama beranda, profil institusi, dan informasi kontak pada footer situs publik.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-gutter-sm">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-secondary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                    <span>Pratinjau</span>
                </a>
                <button type="submit" class="btn-primary">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
            <div class="flex flex-col gap-gutter-lg lg:col-span-8">
                {{-- Hero Beranda --}}
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-gold-text" aria-hidden="true">home</span>
                        <h3 class="font-headline text-title-lg text-on-surface">Hero Beranda</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="hero_eyebrow" class="form-label">Eyebrow</label>
                            <input id="hero_eyebrow" name="hero_eyebrow" type="text" value="{{ old('hero_eyebrow', $hero['eyebrow'] ?? '') }}" maxlength="150" class="form-input @error('hero_eyebrow') border-error @enderror">
                            @error('hero_eyebrow')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="hero_title" class="form-label">Judul Hero <span class="text-error">*</span></label>
                            <input id="hero_title" name="hero_title" type="text" value="{{ old('hero_title', $hero['title'] ?? '') }}" required maxlength="255" class="form-input @error('hero_title') border-error @enderror">
                            @error('hero_title')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="hero_description" class="form-label">Deskripsi Hero <span class="text-error">*</span></label>
                        <textarea id="hero_description" name="hero_description" rows="3" required maxlength="2000" class="form-textarea @error('hero_description') border-error @enderror">{{ old('hero_description', $hero['description'] ?? '') }}</textarea>
                        @error('hero_description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Sambutan Pimpinan --}}
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-gold-text" aria-hidden="true">record_voice_over</span>
                        <h3 class="font-headline text-title-lg text-on-surface">Sambutan Pimpinan</h3>
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="welcome_eyebrow" class="form-label">Eyebrow</label>
                            <input id="welcome_eyebrow" name="welcome_eyebrow" type="text" value="{{ old('welcome_eyebrow', $welcome['eyebrow'] ?? '') }}" maxlength="150" class="form-input @error('welcome_eyebrow') border-error @enderror">
                            @error('welcome_eyebrow')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="welcome_title" class="form-label">Judul Sambutan <span class="text-error">*</span></label>
                            <input id="welcome_title" name="welcome_title" type="text" value="{{ old('welcome_title', $welcome['title'] ?? '') }}" required maxlength="255" class="form-input @error('welcome_title') border-error @enderror">
                            @error('welcome_title')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="welcome_quote" class="form-label">Kutipan Sambutan <span class="text-error">*</span></label>
                        <textarea id="welcome_quote" name="welcome_quote" rows="3" required maxlength="1000" class="form-textarea @error('welcome_quote') border-error @enderror">{{ old('welcome_quote', $welcome['quote'] ?? '') }}</textarea>
                        @error('welcome_quote')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="welcome_paragraph" class="form-label">Paragraf Sambutan <span class="text-error">*</span></label>
                        <textarea id="welcome_paragraph" name="welcome_paragraph" rows="3" required maxlength="2000" class="form-textarea @error('welcome_paragraph') border-error @enderror">{{ old('welcome_paragraph', $welcome['paragraph'] ?? '') }}</textarea>
                        @error('welcome_paragraph')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="welcome_name" class="form-label">Nama Pimpinan <span class="text-error">*</span></label>
                            <input id="welcome_name" name="welcome_name" type="text" value="{{ old('welcome_name', $welcome['name'] ?? '') }}" required maxlength="255" class="form-input @error('welcome_name') border-error @enderror">
                            @error('welcome_name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="welcome_role" class="form-label">Jabatan <span class="text-error">*</span></label>
                            <input id="welcome_role" name="welcome_role" type="text" value="{{ old('welcome_role', $welcome['role'] ?? '') }}" required maxlength="255" class="form-input @error('welcome_role') border-error @enderror">
                            @error('welcome_role')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Profil Institusi --}}
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-gold-text" aria-hidden="true">account_balance</span>
                        <h3 class="font-headline text-title-lg text-on-surface">Profil Institusi</h3>
                    </div>

                    <div>
                        <label for="about" class="form-label">Tentang STH Lexora <span class="text-error">*</span></label>
                        <textarea id="about" name="about" rows="7" required class="form-textarea @error('about') border-error @enderror">{{ old('about', $aboutText) }}</textarea>
                        <p class="form-hint">Pisahkan setiap paragraf dengan satu baris kosong.</p>
                        @error('about')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="vision" class="form-label">Visi <span class="text-error">*</span></label>
                        <textarea id="vision" name="vision" rows="3" required maxlength="2000" class="form-textarea @error('vision') border-error @enderror">{{ old('vision', $profile['vision'] ?? '') }}</textarea>
                        @error('vision')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="missions" class="form-label">Misi <span class="text-error">*</span></label>
                        <textarea id="missions" name="missions" rows="6" required class="form-textarea @error('missions') border-error @enderror" placeholder="Judul Misi | Penjelasan misi...">{{ old('missions', $missionsText) }}</textarea>
                        <p class="form-hint">Satu misi per baris dengan format <code class="rounded-sm bg-surface-container px-1">Judul | Penjelasan</code>. Nomor urut dibuat otomatis.</p>
                        @error('missions')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Footer & Kontak --}}
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-gold-text" aria-hidden="true">contact_page</span>
                        <h3 class="font-headline text-title-lg text-on-surface">Footer &amp; Kontak</h3>
                    </div>

                    <div>
                        <label for="footer_description" class="form-label">Deskripsi Singkat Institusi <span class="text-error">*</span></label>
                        <textarea id="footer_description" name="footer_description" rows="2" required maxlength="1000" class="form-textarea @error('footer_description') border-error @enderror">{{ old('footer_description', $site['description'] ?? '') }}</textarea>
                        @error('footer_description')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="footer_address" class="form-label">Alamat <span class="text-error">*</span></label>
                        <textarea id="footer_address" name="footer_address" rows="2" required maxlength="500" class="form-textarea @error('footer_address') border-error @enderror">{{ old('footer_address', $site['address'] ?? '') }}</textarea>
                        @error('footer_address')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                        <div>
                            <label for="footer_phone" class="form-label">Telepon <span class="text-error">*</span></label>
                            <input id="footer_phone" name="footer_phone" type="text" value="{{ old('footer_phone', $site['phone'] ?? '') }}" required maxlength="50" class="form-input @error('footer_phone') border-error @enderror">
                            @error('footer_phone')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="footer_email" class="form-label">Email Humas <span class="text-error">*</span></label>
                            <input id="footer_email" name="footer_email" type="email" value="{{ old('footer_email', $site['email'] ?? '') }}" required maxlength="255" class="form-input @error('footer_email') border-error @enderror">
                            @error('footer_email')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="footer_legal_email" class="form-label">Email Bantuan Hukum <span class="text-error">*</span></label>
                        <input id="footer_legal_email" name="footer_legal_email" type="email" value="{{ old('footer_legal_email', $site['legal_email'] ?? '') }}" required maxlength="255" class="form-input @error('footer_legal_email') border-error @enderror">
                        @error('footer_legal_email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="flex flex-col gap-gutter-lg lg:sticky lg:top-24 lg:col-span-4">
                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar Hero Beranda</h3>
                    <x-admin.image-field name="hero_image" label="Gambar Hero" :current="$heroImage" remove-name="remove_hero_image" />
                    <div>
                        <label for="hero_image_alt" class="form-label">Teks Alternatif Gambar Hero</label>
                        <input id="hero_image_alt" name="hero_image_alt" type="text" value="{{ old('hero_image_alt', $hero['image_alt'] ?? '') }}" maxlength="255" class="form-input @error('hero_image_alt') border-error @enderror">
                        @error('hero_image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
                    <h3 class="font-headline text-title-lg text-on-surface">Gambar Sambutan</h3>
                    <x-admin.image-field name="welcome_image" label="Foto Pimpinan" :current="$welcomeImage" remove-name="remove_welcome_image" />
                    <div>
                        <label for="welcome_image_alt" class="form-label">Teks Alternatif Foto</label>
                        <input id="welcome_image_alt" name="welcome_image_alt" type="text" value="{{ old('welcome_image_alt', $welcome['image_alt'] ?? '') }}" maxlength="255" class="form-input @error('welcome_image_alt') border-error @enderror">
                        @error('welcome_image_alt')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <div class="flex justify-end gap-gutter-sm">
                    <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</x-admin.layout>
