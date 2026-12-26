@php
    $profile = $profile ?? \App\Support\PublicShowcaseData::profile();
@endphp

<x-layout title="Profil Kampus" description="Profil Sekolah Tinggi Hukum Lexora: sejarah, nilai-nilai dasar, visi, dan misi institusi.">
    <x-page-hero
        image="images/kampus-utama.png"
        image-alt="Gedung Utama Kampus Sekolah Tinggi Hukum Lexora"
        eyebrow="Identitas & Sejarah Institusi"
        title="Profil STH Lexora"
        description="Mengenal lebih dekat institusi pendidikan hukum yang berkomitmen membangun generasi berintegritas."
    />

    {{-- TENTANG STH LEXORA --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Tentang STH Lexora</h2>

                @foreach ($profile['about'] as $paragraph)
                    <p class="font-body text-body-lg text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                @endforeach

                <div class="grid grid-cols-3 gap-gutter-md pt-gutter-md border-t border-outline-variant">
                    @foreach ($profile['stats'] as $stat)
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-headline text-headline-md text-primary tabular-nums">{{ $stat['value'] }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant">{{ $stat['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="p-gutter-sm border border-outline-variant rounded-md bg-surface">
                    <img src="{{ asset('images/halaman-kampus.png') }}" alt="Suasana halaman kampus dan diskusi mahasiswa STH Lexora" class="w-full aspect-[4/3] object-cover rounded-sm">
                </div>
            </div>
        </div>
    </section>

    {{-- NILAI-NILAI DASAR --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                title="Nilai-Nilai Dasar Institusi"
                description="Tiga nilai utama yang menjadi pedoman etika dan akademik bagi seluruh sivitas akademika STH Lexora."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
                @foreach ($profile['values'] as $value)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="w-12 h-12 rounded-sm bg-surface-container-low border border-outline-variant flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $value['icon'] }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $value['title'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $value['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- VISI --}}
    <section class="bg-primary text-on-primary py-section-sm lg:py-section-lg border-b-4 border-secondary">
        <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg text-center flex flex-col items-center gap-gutter-lg">
            <div class="flex items-center gap-gutter-sm">
                <span class="w-8 h-px bg-secondary" aria-hidden="true"></span>
                <h2 class="font-label text-label-md uppercase text-secondary tracking-wider">Visi</h2>
                <span class="w-8 h-px bg-secondary" aria-hidden="true"></span>
            </div>

            <blockquote class="font-display text-headline-lg-mobile lg:text-4xl text-on-primary leading-snug text-balance">
                &ldquo;{{ $profile['vision'] }}&rdquo;
            </blockquote>

            <div class="w-16 h-0.5 bg-secondary" aria-hidden="true"></div>
        </div>
    </section>

    {{-- MISI --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading title="Misi" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                @foreach ($profile['missions'] as $mission)
                    <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
                        <span class="font-headline text-headline-md text-gold-text tabular-nums shrink-0 leading-none">{{ $mission['number'] }}</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-title-lg text-on-surface">{{ $mission['title'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $mission['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KOMITMEN --}}
    <section class="bg-surface py-section-sm lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-5">
                <div class="p-gutter-sm border border-outline-variant rounded-md bg-surface-container-lowest">
                    <img src="{{ asset('images/wisuda.png') }}" alt="Prosesi Wisuda Sarjana Hukum STH Lexora" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-sm">
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Komitmen Kami Mencetak Insan Hukum Beretika</h2>

                @foreach ($profile['commitment'] as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-lg' : 'text-body-md' }} text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                @endforeach

                <div class="pt-gutter-sm">
                    <a href="{{ route('program-studi.index') }}"
                       class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                        Jelajahi Program Studi
                        <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
