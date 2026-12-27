@php
    $perPage = 6;
    $disclaimer = \App\Support\PublicShowcaseData::articleDisclaimer();
    $directoryItems = array_map(fn (array $item): array => [
        'title' => $item['title'],
        'category' => $item['category'],
    ], $articles);
    $initialVisible = min(count($articles), $perPage);
@endphp

<x-layout title="Artikel Hukum" description="Artikel hukum, analisis peraturan, dan kajian ilmiah dari sivitas akademika Sekolah Tinggi Hukum Lexora.">
    <x-page-hero
        :compact="true"
        image="images/perpustakaan-hukum.png"
        image-alt="Koleksi buku hukum dan ruang baca perpustakaan akademik STH Lexora"
        title="Artikel Hukum"
        description="Memperluas wawasan hukum melalui tulisan ilmiah, analisis, dan edukasi yang relevan dengan perkembangan masyarakat."
    >
        <x-slot:breadcrumb>
            <x-breadcrumb tone="dark" :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Artikel Hukum'],
            ]" />
        </x-slot:breadcrumb>

        <x-slot:aside>
            <div class="p-gutter-lg border border-secondary/30 rounded-md bg-primary/60 flex items-center gap-gutter-md">
                <span class="material-symbols-outlined text-display-lg-mobile text-secondary shrink-0" aria-hidden="true">menu_book</span>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-secondary">Publikasi Akademik</span>
                    <span class="font-body text-body-sm text-on-primary-container">Kajian Doktrinal &amp; Literasi Hukum Publik</span>
                </div>
            </div>
        </x-slot:aside>
    </x-page-hero>

    <div x-data="contentDirectory(@js($directoryItems), {{ $perPage }})">
        {{-- PENGANTAR, PENCARIAN & FILTER --}}
        <section class="bg-surface-container-lowest py-section-sm border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
                    <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
                            <span class="font-label text-label-md uppercase text-gold-text">Publikasi Ilmiah</span>
                        </div>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Ruang Pengetahuan dan Pemikiran Hukum</h2>
                    </div>
                    <div class="lg:col-span-7">
                        <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
                            Kanal ini menghimpun artikel edukatif, analisis peraturan perundang-undangan, serta perspektif akademik dari sivitas akademika STH Lexora. Melalui berbagi pengetahuan yang terstruktur dan mudah dipahami, institusi berkomitmen mendorong peningkatan literasi hukum di tengah masyarakat.
                        </p>
                    </div>
                </div>

                {{-- Kontrol pencarian & kategori --}}
                <div class="bg-surface border border-outline-variant rounded-md p-gutter-md lg:p-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
                    <form action="#daftar-artikel" method="get" @submit.prevent="onSearchInput()" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm" role="search" aria-label="Pencarian Artikel Hukum">
                        <div class="relative flex-1 flex items-center">
                            <span class="material-symbols-outlined text-title-md text-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                            <label for="search-artikel" class="sr-only">Cari artikel hukum</label>
                            <input id="search-artikel" type="search" x-model="search" @input="onSearchInput()" placeholder="Cari artikel hukum..." autocomplete="off"
                                   class="w-full pl-10 pr-gutter-md py-2.5 bg-surface-container-lowest border border-outline-variant rounded-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary">
                        </div>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-gutter-xs bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary px-gutter-xl py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150 shrink-0">
                            <span>Cari</span>
                        </button>
                    </form>

                    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant" role="group" aria-label="Filter Kategori Artikel">
                        @foreach ($categories as $category)
                            <button type="button"
                                    @click="setCategory({{ \Illuminate\Support\Js::from($category) }})"
                                    :aria-pressed="(category === {{ \Illuminate\Support\Js::from($category) }}).toString()"
                                    :class="category === {{ \Illuminate\Support\Js::from($category) }} ? 'bg-primary text-on-primary' : 'bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:border-secondary hover:text-on-surface'"
                                    class="px-gutter-md py-2 rounded-sm font-label text-label-md transition-colors duration-150">
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ARTIKEL PILIHAN --}}
        <section class="bg-surface py-section-sm border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
                    <h2 class="font-label text-label-md uppercase text-gold-text">Artikel Pilihan</h2>
                </div>

                @if ($featured)
                    <x-card.article-featured :article="$featured" />
                @else
                    <div class="text-center py-section-sm border border-dashed border-outline-variant rounded-md bg-surface-container-lowest">
                        <p class="font-headline text-headline-sm text-on-surface">Belum ada artikel terbit</p>
                        <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">Artikel hukum yang diterbitkan akan tampil di bagian ini.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- DAFTAR ARTIKEL TERBARU --}}
        <section id="daftar-artikel" class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Artikel Terbaru</h2>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums" aria-live="polite">
                        Menampilkan <span x-text="rangeStart">{{ $initialVisible > 0 ? 1 : 0 }}</span>&ndash;<span x-text="rangeEnd">{{ $initialVisible }}</span> dari <span x-text="filteredCount">{{ count($articles) }}</span> artikel
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($articles as $index => $article)
                        <div x-show="isVisible({{ $index }})" class="h-full">
                            <x-card.article-grid :article="$article" />
                        </div>
                    @endforeach
                </div>

                {{-- Keadaan kosong --}}
                <div x-show="filteredCount === 0" x-cloak class="text-center py-section-sm border border-dashed border-outline-variant rounded-md bg-surface">
                    <p class="font-headline text-headline-sm text-on-surface">Artikel tidak ditemukan</p>
                    <p class="font-body text-body-sm text-on-surface-variant mt-gutter-xs">Coba gunakan kata kunci lain atau pilih kategori yang berbeda.</p>
                    <button type="button" @click="search = ''; setCategory('Semua Kategori')"
                            class="mt-gutter-md inline-flex items-center justify-center border border-primary text-primary hover:bg-primary hover:text-on-primary px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                        Atur Ulang Pencarian
                    </button>
                </div>

                <x-pagination />
            </div>
        </section>
    </div>

    {{-- CATATAN EDUKASI --}}
    <section class="bg-surface py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <x-note icon="info">{{ $disclaimer }}</x-note>
        </div>
    </section>
</x-layout>
