@php
    $site = \App\Support\PublicShowcaseData::site();
    $welcome = \App\Support\PublicShowcaseData::welcome();

    $legalHighlights = [
        [
            'icon' => 'gavel',
            'eyebrow' => 'Klinik Hukum Publik',
            'title' => 'Konsultasi Hukum Gratis',
            'description' => 'Layanan konsultasi tatap muka dan daring untuk persoalan perdata, ketenagakerjaan, serta perlindungan konsumen bersama dosen pembimbing dan advokat publik.',
            'href' => route('layanan-bantuan-hukum.show', 'konsultasi-hukum-perdata'),
        ],
        [
            'icon' => 'balance',
            'eyebrow' => 'Pendampingan Perkara',
            'title' => 'Bantuan Litigasi Pro Bono',
            'description' => 'Pendampingan hukum di pengadilan bagi kelompok rentan dan masyarakat tidak mampu guna menjamin pemenuhan hak atas peradilan yang adil.',
            'href' => route('layanan-bantuan-hukum.show', 'pendampingan-hukum-masyarakat'),
        ],
        [
            'icon' => 'handshake',
            'eyebrow' => 'Penyelesaian Non-Litigasi',
            'title' => 'Mediasi & Edukasi Hukum',
            'description' => 'Fasilitasi mediasi sengketa warga secara musyawarah serta program penyuluhan kesadaran hukum di tingkat kelurahan dan sekolah.',
            'href' => route('layanan-bantuan-hukum.show', 'edukasi-penyuluhan-hukum'),
        ],
    ];
@endphp

<x-layout>
    {{-- HERO --}}
    <x-page-hero
        image="images/perpustakaan-hukum.png"
        image-alt="Gedung Perpustakaan Hukum dan Ruang Akademik STH Lexora"
        eyebrow="Sekolah Tinggi Hukum Lexora"
        title="Membangun Integritas, Menegakkan Keadilan."
        description="Institusi pendidikan tinggi hukum terkemuka di Indonesia yang memadukan tradisi keilmuan hukum klasik, riset konstitusional mutakhir, dan pengabdian masyarakat berstandar internasional."
    >
        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
            <a href="{{ route('program-studi.index') }}"
               class="inline-flex items-center justify-center gap-gutter-sm bg-secondary text-on-secondary hover:opacity-90 px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-opacity duration-150">
                Jelajahi Program Studi
            </a>
            <a href="{{ route('layanan-bantuan-hukum.index') }}"
               class="inline-flex items-center justify-center gap-gutter-sm border border-secondary text-on-primary hover:bg-primary-container px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                Layanan Bantuan Hukum
                <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </x-page-hero>

    {{-- SAMBUTAN PIMPINAN --}}
    <section id="profil" class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-5 max-w-sm lg:max-w-none mx-auto w-full">
                <div class="relative p-gutter-sm border border-outline-variant rounded-md bg-surface">
                    <img src="{{ asset($welcome['image']) }}" alt="{{ $welcome['image_alt'] }}" class="w-full aspect-[3/4] object-cover rounded-sm">
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
                    <span class="font-label text-label-md uppercase text-gold-text tracking-wider">{{ $welcome['eyebrow'] }}</span>
                </div>

                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{{ $welcome['title'] }}</h2>

                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">&ldquo;{{ $welcome['quote'] }}&rdquo;</p>

                <p class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">{{ $welcome['paragraph'] }}</p>

                <div class="pt-gutter-sm border-t border-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-title text-title-md text-on-surface">{{ $welcome['name'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant">{{ $welcome['role'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- BERITA TERKINI --}}
    <section id="berita" class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Berita Terkini</h2>
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150 self-start">
                    <span>Arsip Berita</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-7">
                    <x-card.news-featured :news="$featuredNews" />
                </div>

                <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                    @foreach ($supportingNews as $news)
                        <x-card.news-horizontal :news="$news" class="flex-1" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- PENGUMUMAN AKADEMIK --}}
    <section id="pengumuman" class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-4 flex flex-col gap-gutter-sm">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Pengumuman Akademik</h2>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Edaran resmi Sekretariat Akademik, jadwal penerimaan mahasiswa baru, serta agenda ilmiah kampus.
                </p>
                <a href="{{ route('berita.index') }}#pengumuman" class="mt-gutter-sm inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150 self-start">
                    <span>Semua Pengumuman</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="lg:col-span-8 divide-y divide-outline-variant border-t border-b border-outline-variant">
                @foreach ($announcements as $announcement)
                    <x-card.announcement :announcement="$announcement" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- LEMBAGA BANTUAN HUKUM --}}
    <section id="bantuan-hukum" class="bg-primary text-on-primary py-section-sm lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
                <div class="max-w-2xl flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary">Lembaga Bantuan Hukum STH Lexora</h2>
                    <p class="font-body text-body-lg text-on-primary-container text-pretty">
                        Sebagai bentuk tanggung jawab moral perguruan tinggi, Klinik Hukum Publik STH Lexora menyediakan layanan konsultasi dan pendampingan hukum cuma-cuma bagi masyarakat yang membutuhkan.
                    </p>
                </div>
                <a href="{{ route('layanan-bantuan-hukum.index') }}"
                   class="shrink-0 self-start lg:self-auto inline-flex items-center justify-center gap-gutter-sm bg-secondary text-on-secondary hover:opacity-90 px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-opacity duration-150">
                    Lihat Semua Layanan
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($legalHighlights as $highlight)
                    <a href="{{ $highlight['href'] }}" class="group bg-primary-container border border-secondary/30 rounded-md p-gutter-lg flex flex-col gap-gutter-md h-full hover:bg-primary-container/80 hover:border-secondary transition-colors duration-150">
                        <span class="material-symbols-outlined text-headline-md text-secondary" aria-hidden="true">{{ $highlight['icon'] }}</span>
                        <header class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm uppercase text-secondary">{{ $highlight['eyebrow'] }}</span>
                            <h3 class="font-headline text-headline-sm text-on-primary">{{ $highlight['title'] }}</h3>
                        </header>
                        <p class="font-body text-body-md text-on-primary-container">{{ $highlight['description'] }}</p>
                        <span class="mt-auto inline-flex items-center gap-gutter-xs font-label text-label-lg text-secondary group-hover:text-on-primary transition-colors duration-150">
                            Lihat Detail
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ARTIKEL HUKUM --}}
    <section id="artikel-hukum" class="bg-surface py-section-sm lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Artikel Hukum</h2>
                <a href="{{ route('artikel-hukum.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150 self-start">
                    <span>Jelajahi Semua Artikel</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($articles as $article)
                    <x-card.article-text :article="$article" />
                @endforeach
            </div>
        </div>
    </section>

</x-layout>
