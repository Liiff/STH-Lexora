@php
    $isAnnouncement = isset($announcement) && $announcement !== null;
    $item = $isAnnouncement ? $announcement : $news;
    $backLabel = $isAnnouncement ? 'Kembali ke Pengumuman' : 'Kembali ke Berita';
    $backUrl = $isAnnouncement ? route('berita.index') . '#pengumuman' : route('berita.index');
    $shareUrl = request()->url();
    $shareText = $item['title'];
    $hasImage = ! empty($item['image']);
@endphp

<x-layout :title="$item['title']" :description="$item['excerpt']">
    {{-- BREADCRUMB & HEADER ARTIKEL --}}
    <section class="bg-surface-container-lowest border-b border-outline-variant py-section-sm">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="mb-gutter-lg">
                @if ($isAnnouncement)
                    <x-breadcrumb :items="[
                        ['label' => 'Beranda', 'url' => route('home')],
                        ['label' => 'Berita & Pengumuman', 'url' => route('berita.index') . '#pengumuman'],
                        ['label' => 'Pengumuman'],
                    ]" />
                @else
                    <x-breadcrumb :items="[
                        ['label' => 'Beranda', 'url' => route('home')],
                        ['label' => 'Berita & Pengumuman', 'url' => route('berita.index')],
                        ['label' => 'Detail Berita'],
                    ]" />
                @endif
            </div>

            <div class="max-w-4xl flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-surface-container-low border border-outline-variant text-gold-text font-label text-label-md uppercase">{{ $isAnnouncement ? 'Pengumuman Resmi' : $item['category'] }}</span>
                    @if ($isAnnouncement && ! empty($item['is_new']))
                        <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm uppercase text-gold-text">
                            <span class="inline-block w-2 h-2 rounded-full bg-secondary" aria-hidden="true"></span>
                            Terbaru
                        </span>
                    @endif
                </div>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">{{ $item['title'] }}</h1>

                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $isAnnouncement ? $item['excerpt'] : $item['lead'] }}</p>

                <div class="pt-gutter-sm flex flex-wrap items-center gap-gutter-sm sm:gap-gutter-md font-body text-body-sm text-on-surface-variant border-t border-outline-variant">
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-md text-gold-text" aria-hidden="true">calendar_today</span>
                        <time datetime="{{ $item['date_iso'] }}" class="tabular-nums">{{ $item['date'] }}</time>
                    </div>
                    <span class="hidden sm:inline text-outline-variant" aria-hidden="true">&bull;</span>
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-md text-gold-text" aria-hidden="true">person</span>
                        <span>{{ $isAnnouncement ? 'Sekretariat Akademik STH Lexora' : $item['author'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ISI & SIDEBAR --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg lg:gap-gutter-xl">
                @if ($hasImage)
                    <figure class="flex flex-col gap-gutter-sm">
                        <div class="aspect-[16/9] w-full rounded-md overflow-hidden border border-outline-variant bg-surface-container">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['image_alt'] ?? $item['title'] }}" class="w-full h-full object-cover">
                        </div>
                        @if (! empty($item['caption']))
                            <figcaption class="font-body text-body-sm text-on-surface-variant">{{ $item['caption'] }}</figcaption>
                        @endif
                    </figure>
                @elseif ($isAnnouncement)
                    <div class="flex items-center gap-gutter-md bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg">
                        <div class="w-16 h-16 shrink-0 rounded-sm bg-primary text-on-primary flex flex-col items-center justify-center">
                            <span class="font-headline text-headline-sm tabular-nums leading-none">{{ $item['day'] }}</span>
                            <span class="font-label text-label-sm uppercase text-secondary mt-1">{{ \Illuminate\Support\Str::before($item['month_year'], ' ') }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm uppercase text-gold-text">Tanggal Pengumuman</span>
                            <span class="font-title text-title-md text-on-surface">{{ $item['date'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Diterbitkan oleh Sekretariat Akademik STH Lexora</span>
                        </div>
                    </div>
                @endif

                <div class="max-w-prose">
                    <x-body-blocks :blocks="$item['body']" />
                </div>

                <footer class="pt-gutter-lg border-t border-outline-variant flex flex-col gap-gutter-lg">
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm uppercase text-gold-text">Informasi Publikasi</span>
                            <span class="font-body text-body-sm text-on-surface-variant">
                                Diterbitkan oleh {{ $isAnnouncement ? 'Sekretariat Akademik STH Lexora' : $item['author'] }} &bull; {{ $item['date'] }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span class="font-label text-label-sm uppercase text-on-surface-variant mr-gutter-xs">Bagikan:</span>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke LinkedIn"
                               class="inline-flex items-center justify-center px-gutter-sm py-1.5 rounded-sm border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-sm transition-colors duration-150">LinkedIn</a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke X"
                               class="inline-flex items-center justify-center px-gutter-sm py-1.5 rounded-sm border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-sm transition-colors duration-150">X</a>
                            <a href="https://wa.me/?text={{ urlencode($shareText . ' ' . $shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke WhatsApp"
                               class="inline-flex items-center justify-center px-gutter-sm py-1.5 rounded-sm border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-sm transition-colors duration-150">WhatsApp</a>
                        </div>
                    </div>

                    <div>
                        <a href="{{ $backUrl }}"
                           class="inline-flex items-center gap-gutter-sm border border-primary text-primary hover:bg-primary hover:text-on-primary px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span>{{ $backLabel }}</span>
                        </a>
                    </div>
                </footer>
            </article>

            <aside aria-label="Berita Terbaru" class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm pb-gutter-sm border-b border-outline-variant">
                        <span class="w-4 h-px bg-secondary" aria-hidden="true"></span>
                        <h2 class="font-headline text-headline-sm text-on-surface">Berita Terbaru</h2>
                    </div>

                    <div class="flex flex-col">
                        @foreach ($latest as $latestItem)
                            <x-card.news-compact :news="$latestItem" />
                        @endforeach
                    </div>

                    <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
                        <span>Lihat Semua Berita</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- BERITA TERKAIT --}}
    <section id="berita-terkait" class="bg-surface-container-lowest py-section-sm lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Berita Terkait</h2>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
                    <span>Lihat Semua Berita</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($related as $relatedItem)
                    <x-card.news-grid :news="$relatedItem" />
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
