@php
    $perPage = 6;
    $directoryItems = array_map(fn (array $item): array => [
        'title' => $item['title'],
        'category' => $item['category'],
    ], $news);
@endphp

<x-layout title="Berita & Pengumuman" description="Informasi terbaru, kegiatan, dan pengumuman resmi Sekolah Tinggi Hukum Lexora.">
    <x-page-hero
        :compact="true"
        title="Berita & Pengumuman"
        description="Informasi terbaru, kegiatan, dan pengumuman resmi STH Lexora."
    >
        <x-slot:breadcrumb>
            <x-breadcrumb tone="dark" :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Berita & Pengumuman'],
            ]" />
        </x-slot:breadcrumb>

        <x-slot:aside>
            <div class="p-gutter-lg border border-secondary/30 rounded-md bg-primary/60 flex items-center gap-gutter-md">
                <x-emblem :size="56" />
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-secondary">Sekretariat Akademik</span>
                    <span class="font-body text-body-sm text-on-primary-container">Pusat Dokumentasi &amp; Siaran Resmi Kampus</span>
                </div>
            </div>
        </x-slot:aside>
    </x-page-hero>

    {{-- BERITA UTAMA --}}
    <section class="bg-surface-container-lowest py-section-sm border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
                <h2 class="font-label text-label-md uppercase text-gold-text">Berita Utama</h2>
            </div>

            @if ($featured)
                <x-card.news-spotlight :news="$featured" />
            @else
                <div class="text-center py-section-sm border border-dashed border-outline-variant rounded-md bg-surface">
                    <p class="font-headline text-headline-sm text-on-surface">Belum ada berita terbit</p>
                    <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">Berita yang diterbitkan akan tampil di bagian ini.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- DAFTAR BERITA --}}
    <section id="daftar-berita" class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant"
             x-data="contentDirectory(@js($directoryItems), {{ $perPage }})">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Daftar Berita Kampus</h2>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums" aria-live="polite">
                    Menampilkan <span x-text="rangeStart">{{ min(count($news), $perPage) > 0 ? 1 : 0 }}</span>&ndash;<span x-text="rangeEnd">{{ min(count($news), $perPage) }}</span> dari <span x-text="filteredCount">{{ count($news) }}</span> berita
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($news as $index => $item)
                    <div x-show="isVisible({{ $index }})" class="h-full">
                        <x-card.news-grid :news="$item" />
                    </div>
                @endforeach
            </div>

            <div x-show="filteredCount === 0" x-cloak class="text-center py-section-sm border border-dashed border-outline-variant rounded-md bg-surface-container-lowest">
                <p class="font-headline text-headline-sm text-on-surface">Belum ada berita</p>
                <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">Silakan kembali ke halaman pertama untuk melihat daftar berita.</p>
            </div>

            <x-pagination />
        </div>
    </section>

    {{-- PENGUMUMAN RESMI --}}
    <section id="pengumuman" class="bg-surface-container-lowest py-section-sm lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-4 flex flex-col gap-gutter-sm">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Pengumuman Resmi</h2>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Surat edaran Sekretariat Akademik, kalender ujian, panggilan naskah jurnal, serta informasi beasiswa resmi STH Lexora.
                </p>
            </div>

            <div class="lg:col-span-8 bg-surface border border-outline-variant rounded-md px-gutter-md lg:px-gutter-lg divide-y divide-outline-variant">
                @foreach ($announcements as $announcement)
                    <x-card.announcement :announcement="$announcement" :detailed="true" />
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
