<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk ke Sistem Administrasi — STH Lexora</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-surface font-body text-on-surface antialiased">
    <main class="grid flex-1 grid-cols-1 lg:grid-cols-2">
        {{-- Panel identitas --}}
        <section class="relative flex flex-col justify-between overflow-hidden border-b-4 border-secondary bg-dark-navy bg-cover bg-center p-section-sm text-on-primary lg:border-b-0 lg:border-r-4 lg:p-section-lg"
                 style="background-image: url('{{ asset('images/perpustakaan-hukum.png') }}');">
            <div class="absolute inset-0 bg-gradient-to-br from-dark-navy/95 via-dark-navy/90 to-primary/85" aria-hidden="true"></div>

            <div class="relative z-10 flex items-center gap-gutter-sm">
                <x-emblem :size="44" />
                <div class="flex flex-col">
                    <span class="font-label text-label-sm uppercase tracking-wider text-secondary">Sekolah Tinggi Hukum Lexora</span>
                    <span class="font-body text-body-sm text-on-primary-container">Portal Administrasi Internal</span>
                </div>
            </div>

            <div class="relative z-10 my-section-sm flex max-w-lg flex-col gap-gutter-md">
                <div class="h-0.5 w-12 bg-secondary" aria-hidden="true"></div>
                <h1 class="text-balance font-display text-display-lg-mobile text-on-primary lg:text-display-lg">Selamat Datang Kembali</h1>
                <p class="text-pretty font-body text-body-lg text-on-primary-container">
                    Kelola informasi, publikasi, dan layanan akademik STH Lexora melalui sistem administrasi terpadu.
                </p>
            </div>

            <div class="relative z-10 flex items-center gap-gutter-sm font-body text-body-sm text-on-primary-container/90">
                <span class="material-symbols-outlined shrink-0 text-title-md text-secondary" aria-hidden="true">verified_user</span>
                <span>Sistem Pengelolaan Akademik &amp; Publikasi Resmi</span>
            </div>
        </section>

        {{-- Panel formulir --}}
        <section class="flex flex-col justify-between bg-surface p-gutter-lg lg:p-section-lg">
            <div class="flex flex-1 items-center justify-center py-section-sm">
                <div class="flex w-full max-w-md flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-lg rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg sm:p-gutter-xl" x-data="{ showPassword: false }">
                        <div class="flex flex-col gap-gutter-xs">
                            <h2 class="font-headline text-headline-md text-on-surface">Masuk ke Dashboard</h2>
                            <p class="font-body text-body-md text-on-surface-variant">Silakan masuk menggunakan akun yang telah terdaftar.</p>
                        </div>

                        @if (session('success'))
                            <div role="status" class="flex items-start gap-gutter-sm rounded-sm border border-secondary/50 bg-surface px-gutter-md py-gutter-sm">
                                <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-md text-gold-text" aria-hidden="true">check_circle</span>
                                <p class="font-body text-body-sm text-on-surface">{{ session('success') }}</p>
                            </div>
                        @endif

                        <form id="admin-login-form" action="{{ route('admin.login.store') }}" method="POST" class="flex flex-col gap-gutter-md" novalidate>
                            @csrf

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="admin-email" class="font-label text-label-lg text-on-surface">Alamat Email</label>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">mail</span>
                                    <input id="admin-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required placeholder="nama@sthlexora.ac.id"
                                           @class([
                                               'w-full rounded-sm border bg-surface-container-lowest py-3 pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-1',
                                               'border-error focus:border-error focus:ring-error' => $errors->has('email'),
                                               'border-outline-variant focus:border-primary focus:ring-primary' => ! $errors->has('email'),
                                           ])
                                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                                </div>
                                @error('email')
                                    <p id="email-error" class="flex items-start gap-gutter-xs font-body text-body-sm text-error">
                                        <span class="material-symbols-outlined shrink-0 text-title-md" aria-hidden="true">error_outline</span>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="admin-password" class="font-label text-label-lg text-on-surface">Kata Sandi</label>
                                <div class="relative flex items-center">
                                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-title-md text-on-surface-variant" aria-hidden="true">key</span>
                                    <input id="admin-password" name="password" :type="showPassword ? 'text' : 'password'" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi"
                                           @class([
                                               'w-full rounded-sm border bg-surface-container-lowest py-3 pl-10 pr-12 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:ring-1',
                                               'border-error focus:border-error focus:ring-error' => $errors->has('password'),
                                               'border-outline-variant focus:border-primary focus:ring-primary' => ! $errors->has('password'),
                                           ])
                                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                                    <button type="button" @click="showPassword = ! showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :aria-pressed="showPassword.toString()"
                                            class="absolute right-2 inline-flex h-9 w-9 items-center justify-center rounded-sm text-on-surface-variant transition-colors duration-150 hover:bg-surface-container-low hover:text-on-surface">
                                        <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                                    </button>
                                </div>
                                @error('password')
                                    <p id="password-error" class="flex items-start gap-gutter-xs font-body text-body-sm text-error">
                                        <span class="material-symbols-outlined shrink-0 text-title-md" aria-hidden="true">error_outline</span>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
                                <label for="remember-me" class="flex cursor-pointer select-none items-center gap-gutter-sm font-body text-body-sm text-on-surface-variant">
                                    <input id="remember-me" name="remember" type="checkbox" value="1" @checked(old('remember')) class="h-4 w-4 rounded-sm border-outline-variant text-primary focus:ring-primary">
                                    Ingat saya
                                </label>
                            </div>

                            <button type="submit" class="mt-gutter-sm inline-flex w-full items-center justify-center gap-gutter-xs rounded-sm bg-primary px-gutter-lg py-3.5 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                                <span>Masuk</span>
                            </button>

                            <p class="text-center font-body text-body-sm text-on-surface-variant">
                                <a href="{{ route('home') }}" class="font-label text-label-md text-primary transition-colors duration-150 hover:text-gold-text">&larr; Kembali ke situs publik</a>
                            </p>
                        </form>
                    </div>

                    <div class="flex items-start gap-gutter-sm rounded-md border border-outline-variant bg-surface-container-low px-gutter-md py-gutter-sm">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-md text-gold-text" aria-hidden="true">lock</span>
                        <p class="text-pretty font-body text-body-sm text-on-surface-variant">
                            Halaman ini hanya dapat diakses oleh pengguna yang memiliki akun resmi STH Lexora. Tidak tersedia pendaftaran publik.
                        </p>
                    </div>
                </div>
            </div>

            <footer class="pt-gutter-lg text-center">
                <p class="font-body text-body-sm text-on-surface-variant">&copy; {{ date('Y') }} STH Lexora. Seluruh hak dilindungi.</p>
            </footer>
        </section>
    </main>
</body>
</html>
