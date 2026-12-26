@php
    $intro = [
        'STH Lexora berkomitmen menyelenggarakan pendidikan tinggi hukum yang memadukan penguasaan teori hukum secara mendalam, ketajaman berpikir kritis, serta penghayatan etika profesi hukum yang kokoh.',
        'Setiap program studi dirancang untuk membekali mahasiswa dengan landasan doktrinal, metodologi riset hukum, dan kepekaan terhadap dinamika keadilan di masyarakat, sehingga lulusan siap berkontribusi di berbagai bidang profesi hukum secara berintegritas.',
    ];
@endphp

<x-layout title="Program Studi" description="Pilihan program studi Sarjana dan Magister Hukum di Sekolah Tinggi Hukum Lexora.">
    <x-page-hero
        image="images/penelitian-konstitusi.png"
        image-alt="Mahasiswa hukum STH Lexora belajar dan menelaah literatur di perpustakaan"
        title="Program Studi"
        description="Temukan pilihan pendidikan hukum untuk membangun kompetensi, integritas, dan masa depan profesional."
    />

    {{-- PENGANTAR --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-5">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Pendidikan Hukum yang Berkualitas</h2>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                @foreach ($intro as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-lg' : 'text-body-md' }} text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- DAFTAR PROGRAM STUDI --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                eyebrow="Pilihan Jenjang"
                title="Program Studi di STH Lexora"
                description="Dua jenjang pendidikan hukum yang dirancang saling melengkapi untuk membentuk lulusan yang kompeten dan beretika."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                @foreach ($programs as $program)
                    <x-card.program :program="$program" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN AKADEMIK --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                title="Mengapa Memilih STH Lexora?"
                description="Pendekatan pembelajaran yang dirancang untuk membentuk sarjana dan magister hukum yang tangguh secara intelektual dan etis."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($reasons as $reason)
                    <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md h-full">
                        <div class="w-12 h-12 rounded-sm bg-surface-container-lowest border border-outline-variant flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $reason['icon'] }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $reason['title'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $reason['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AJAKAN --}}
    <section class="bg-primary text-on-primary py-section-sm lg:py-section-lg border-b-4 border-secondary">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg text-center flex flex-col items-center gap-gutter-md">
            <div class="w-14 h-0.5 bg-secondary" aria-hidden="true"></div>
            <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-on-primary text-balance">Mulai Perjalanan Akademik Anda</h2>
            <p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">
                Pelajari sejarah, nilai-nilai institusi, serta dedikasi STH Lexora dalam membentuk insan hukum yang unggul dan berintegritas.
            </p>
            <div class="pt-gutter-sm">
                <a href="{{ route('profil') }}"
                   class="inline-flex items-center justify-center gap-gutter-sm bg-secondary text-on-secondary hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-opacity duration-150">
                    Kenali STH Lexora
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
</x-layout>
