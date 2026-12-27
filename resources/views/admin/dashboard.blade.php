@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $today = \App\Support\ContentFormatter::todayLong();
    $toneClasses = [
        'primary' => 'bg-primary/10 text-primary',
        'gold' => 'bg-secondary/20 text-gold-text',
    ];
    $badgeClasses = [
        'published' => 'badge-primary',
        'active' => 'badge-gold',
        'draft' => 'badge-muted',
    ];
@endphp

<x-admin.layout title="Dashboard" :breadcrumb="'Admin / Dashboard'">
    {{-- Sambutan --}}
    <section class="admin-card flex flex-col justify-between gap-gutter-md p-gutter-lg sm:flex-row sm:items-center">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm uppercase tabular-nums text-gold-text">{{ $today }}</span>
            <h2 class="font-headline text-headline-md text-on-surface">Selamat Datang, {{ $user->name }}</h2>
            <p class="font-body text-body-md text-on-surface-variant">
                Berikut ringkasan pengelolaan konten dan aktivitas website STH Lexora.
                @if ($totalUsers !== null)
                    <span class="whitespace-nowrap">Terdapat <span class="font-label text-label-md text-on-surface">{{ $totalUsers }}</span> pengguna terdaftar.</span>
                @endif
            </p>
        </div>

        <div class="flex shrink-0 flex-wrap items-center gap-gutter-sm">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-secondary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                <span>Lihat Situs Publik</span>
            </a>
        </div>
    </section>

    {{-- Ringkasan jumlah data 6 modul --}}
    <section aria-label="Ringkasan Data Modul" class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($counts as $card)
            @if ($card['route'])
                <a href="{{ $card['route'] }}" class="admin-card flex items-center justify-between gap-gutter-md p-gutter-lg transition-colors duration-150 hover:border-secondary">
            @else
                <div class="admin-card flex items-center justify-between gap-gutter-md p-gutter-lg">
            @endif
                    <div class="flex min-w-0 flex-col gap-gutter-xs">
                        <span class="font-label text-label-md uppercase text-on-surface-variant">{{ $card['label'] }}</span>
                        <span class="font-headline text-headline-lg tabular-nums text-on-surface">{{ $card['count'] }}</span>
                        <span class="font-body text-body-sm text-on-surface-variant">
                            @if ($card['published'] !== null)
                                {{ $card['published'] }} terbit/aktif dari {{ $card['count'] }} data
                            @else
                                Total data
                            @endif
                        </span>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md {{ $toneClasses[$card['tone']] ?? $toneClasses['primary'] }}">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $card['icon'] }}</span>
                    </div>
            @if ($card['route'])
                </a>
            @else
                </div>
            @endif
        @endforeach
    </section>

    {{-- Aksi cepat --}}
    <section aria-label="Aksi Cepat" class="admin-card flex flex-col gap-gutter-md p-gutter-lg">
        <h2 class="font-headline text-headline-sm text-on-surface">Aksi Cepat</h2>
        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('admin.news.create') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded-sm bg-primary px-gutter-md py-3 font-label text-label-lg text-on-primary transition-colors duration-150 hover:bg-primary-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_circle</span>
                <span>Tambah Berita</span>
            </a>
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded-sm border border-primary bg-surface px-gutter-md py-3 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary hover:text-on-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">campaign</span>
                <span>Tambah Pengumuman</span>
            </a>
            <a href="{{ route('admin.legal-articles.create') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded-sm border border-primary bg-surface px-gutter-md py-3 font-label text-label-lg text-primary transition-colors duration-150 hover:bg-primary hover:text-on-primary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu_book</span>
                <span>Tambah Artikel Hukum</span>
            </a>
            @if ($isAdmin)
                <a href="{{ route('admin.legal-services.create') }}" class="inline-flex items-center justify-center gap-gutter-xs rounded-sm border border-outline-variant bg-surface px-gutter-md py-3 font-label text-label-lg text-on-surface transition-colors duration-150 hover:border-secondary">
                    <span class="material-symbols-outlined text-title-md text-gold-text" aria-hidden="true">balance</span>
                    <span>Tambah Layanan Bantuan Hukum</span>
                </a>
            @endif
        </div>
    </section>

    {{-- Konten terbaru & aktivitas --}}
    <div class="grid grid-cols-1 items-start gap-gutter-lg lg:grid-cols-12">
        <section aria-label="Konten Terbaru" class="admin-card flex flex-col overflow-hidden lg:col-span-8">
            <div class="flex items-center justify-between gap-gutter-md border-b border-outline-variant px-gutter-lg py-gutter-md">
                <h2 class="font-headline text-headline-sm text-on-surface">Konten Terbaru</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low">
                            <th scope="col" class="table-th pl-gutter-lg">Judul</th>
                            <th scope="col" class="table-th">Modul</th>
                            <th scope="col" class="table-th">Status</th>
                            <th scope="col" class="table-th">Tanggal</th>
                            <th scope="col" class="table-th pr-gutter-lg text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                        @forelse ($recent as $item)
                            <tr class="transition-colors duration-150 hover:bg-surface-container-low/50">
                                <td class="table-td max-w-xs pl-gutter-lg font-medium text-on-surface">
                                    <span class="line-clamp-2" title="{{ $item['title'] }}">{{ $item['title'] }}</span>
                                </td>
                                <td class="table-td whitespace-nowrap text-on-surface-variant">{{ $item['module'] }}</td>
                                <td class="table-td">
                                    <span class="badge {{ $badgeClasses[$item['tone']] ?? 'badge-muted' }}">{{ $item['status'] }}</span>
                                </td>
                                <td class="table-td whitespace-nowrap tabular-nums text-on-surface-variant">{{ $item['date'] }}</td>
                                <td class="table-td whitespace-nowrap pr-gutter-lg text-right">
                                    <a href="{{ $item['edit_url'] }}" class="font-label text-label-md text-primary transition-colors duration-150 hover:text-gold-text">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-gutter-lg py-section-sm text-center font-body text-body-md text-on-surface-variant">
                                    Belum ada konten yang dikelola.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-label="Aktivitas Terbaru" class="admin-card flex flex-col gap-gutter-md p-gutter-lg lg:col-span-4">
            <h2 class="font-headline text-headline-sm text-on-surface">Aktivitas Terbaru</h2>

            <ol class="flex flex-col gap-gutter-md">
                @forelse ($activities as $activity)
                    <li class="flex items-start gap-gutter-sm border-b border-outline-variant pb-gutter-md last:border-b-0 last:pb-0">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $activity['icon'] }}</span>
                        </span>
                        <div class="flex min-w-0 flex-col gap-gutter-xs">
                            <p class="break-words font-body text-body-sm text-on-surface">{{ $activity['text'] }}</p>
                            <span class="font-body text-body-sm tabular-nums text-on-surface-variant">{{ $activity['time'] }}</span>
                        </div>
                    </li>
                @empty
                    <li class="font-body text-body-sm text-on-surface-variant">Belum ada aktivitas konten.</li>
                @endforelse
            </ol>
        </section>
    </div>
</x-admin.layout>
