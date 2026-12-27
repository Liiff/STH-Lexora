@props([
    'title' => 'Dashboard',
    'breadcrumb' => null,
])

@php
    $authUser = auth()->user();
    $isAdmin = $authUser?->isAdmin() ?? false;
    $roleLabel = $authUser?->roleLabel() ?? 'Pengguna';
    $initials = \App\Support\ContentFormatter::initials($authUser?->name);

    $mainNav = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.news.index', 'pattern' => 'admin.news.*', 'active' => request()->routeIs('admin.news.*')],
        ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => 'admin.announcements.index', 'pattern' => 'admin.announcements.*', 'active' => request()->routeIs('admin.announcements.*')],
        ['label' => 'Artikel Hukum', 'icon' => 'menu_book', 'route' => 'admin.legal-articles.index', 'pattern' => 'admin.legal-articles.*', 'active' => request()->routeIs('admin.legal-articles.*')],
    ];

    $adminNav = [
        ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.study-programs.index', 'active' => request()->routeIs('admin.study-programs.*')],
        ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.facilities.index', 'active' => request()->routeIs('admin.facilities.*')],
        ['label' => 'Layanan Bantuan Hukum', 'icon' => 'balance', 'route' => 'admin.legal-services.index', 'active' => request()->routeIs('admin.legal-services.*')],
    ];

    $settingsNav = [
        ['label' => 'Pengaturan Website', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*')],
        ['label' => 'Pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*')],
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Admin STH Lexora</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface font-body text-on-surface antialiased" x-data="{ sidebarOpen: false }">
    <a href="#konten-admin" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-[60] focus:rounded-sm focus:bg-primary focus:px-gutter-md focus:py-2 focus:font-label focus:text-label-lg focus:text-on-primary">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen lg:flex">
        {{-- Overlay drawer mobile --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-dark-navy/60 lg:hidden" aria-hidden="true"></div>

        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col justify-between bg-dark-navy text-on-primary transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               aria-label="Navigasi panel admin">
            <div class="flex min-h-0 flex-1 flex-col">
                <div class="flex h-20 shrink-0 items-center gap-gutter-sm border-b border-primary-container px-gutter-lg">
                    <x-emblem :size="36" />
                    <div class="flex min-w-0 flex-col">
                        <span class="font-headline text-title-md leading-none text-on-primary">STH Lexora</span>
                        <span class="mt-1 font-label text-label-sm uppercase text-secondary">Admin Panel</span>
                    </div>
                    <button type="button" @click="sidebarOpen = false" class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-sm text-on-primary-container hover:bg-primary-container hover:text-on-primary lg:hidden" aria-label="Tutup menu panel admin">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
                    </button>
                </div>

                <nav aria-label="Menu Administrasi" class="flex flex-1 flex-col gap-gutter-xs overflow-y-auto p-gutter-md">
                    @foreach ($mainNav as $item)
                        <a href="{{ route($item['route']) }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="flex items-center gap-gutter-sm rounded-sm border-l-2 px-gutter-md py-2.5 transition-colors duration-150 {{ $item['active'] ? 'border-secondary bg-primary font-label text-label-lg text-secondary' : 'border-transparent font-body text-body-sm text-on-primary-container hover:bg-primary-container hover:text-on-primary' }}">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    @if ($isAdmin)
                        <div class="my-gutter-sm border-t border-primary-container"></div>

                        @foreach ($adminNav as $item)
                            <a href="{{ route($item['route']) }}"
                               @if ($item['active']) aria-current="page" @endif
                               class="flex items-center gap-gutter-sm rounded-sm border-l-2 px-gutter-md py-2.5 transition-colors duration-150 {{ $item['active'] ? 'border-secondary bg-primary font-label text-label-lg text-secondary' : 'border-transparent font-body text-body-sm text-on-primary-container hover:bg-primary-container hover:text-on-primary' }}">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach

                        <div class="my-gutter-sm border-t border-primary-container"></div>

                        @foreach ($settingsNav as $item)
                            <a href="{{ route($item['route']) }}"
                               @if ($item['active']) aria-current="page" @endif
                               class="flex items-center gap-gutter-sm rounded-sm border-l-2 px-gutter-md py-2.5 transition-colors duration-150 {{ $item['active'] ? 'border-secondary bg-primary font-label text-label-lg text-secondary' : 'border-transparent font-body text-body-sm text-on-primary-container hover:bg-primary-container hover:text-on-primary' }}">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    @endif
                </nav>
            </div>

            <div class="flex shrink-0 flex-col gap-gutter-md border-t border-primary-container p-gutter-md">
                <div class="flex items-center gap-gutter-sm rounded-sm border border-primary-container bg-primary/60 p-gutter-sm">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-secondary/40 bg-primary text-secondary">
                        <span class="font-label text-label-md">{{ $initials }}</span>
                    </div>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-label text-label-lg text-on-primary">{{ $authUser?->name }}</span>
                        <span class="font-label text-label-sm uppercase text-secondary">{{ $roleLabel }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-gutter-sm rounded-sm px-gutter-md py-2.5 font-label text-label-lg text-on-primary-container transition-colors duration-150 hover:bg-primary-container hover:text-on-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area kerja --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-gutter-md border-b border-outline-variant bg-surface-container-lowest px-gutter-md lg:h-20 lg:px-gutter-lg">
                <div class="flex min-w-0 items-center gap-gutter-md">
                    <button type="button" @click="sidebarOpen = true" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface lg:hidden" aria-label="Buka menu panel admin">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                    </button>
                    <div class="flex min-w-0 flex-col">
                        <span class="truncate font-body text-body-sm text-on-surface-variant">{{ $breadcrumb ?? 'Admin / '.$title }}</span>
                        <span class="truncate font-headline text-title-lg leading-tight text-on-surface lg:text-headline-sm">{{ $title }}</span>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-gutter-sm">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden items-center gap-gutter-xs rounded-sm border border-outline-variant bg-surface px-gutter-md py-2 font-label text-label-lg text-on-surface transition-colors duration-150 hover:border-secondary sm:inline-flex">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        <span>Lihat Situs Publik</span>
                    </a>
                    <div class="flex items-center gap-gutter-sm pl-gutter-sm sm:border-l sm:border-outline-variant">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-secondary/40 bg-primary text-secondary">
                            <span class="font-label text-label-lg">{{ $initials }}</span>
                        </div>
                        <div class="hidden flex-col sm:flex">
                            <span class="max-w-[10rem] truncate font-label text-label-lg leading-none text-on-surface">{{ $authUser?->name }}</span>
                            <span class="mt-1 font-label text-label-sm uppercase text-gold-text">{{ $roleLabel }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <main id="konten-admin" class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-gutter-lg p-gutter-md lg:p-gutter-lg">
                @if (session('success'))
                    <div role="status" class="flex items-start gap-gutter-sm rounded-md border border-secondary/50 bg-surface-container-lowest px-gutter-md py-gutter-md">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-lg text-gold-text" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md text-on-surface">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="flex items-start gap-gutter-sm rounded-md border border-error/40 bg-error/5 px-gutter-md py-gutter-md">
                        <span class="material-symbols-outlined mt-0.5 shrink-0 text-title-lg text-error" aria-hidden="true">error</span>
                        <p class="font-body text-body-md text-error">{{ session('error') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="rounded-md border border-error/40 bg-error/5 px-gutter-md py-gutter-md">
                        <p class="flex items-center gap-gutter-sm font-label text-label-lg text-error">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">error</span>
                            Periksa kembali isian berikut:
                        </p>
                        <ul class="mt-gutter-xs list-disc space-y-1 pl-6 font-body text-body-sm text-error">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
