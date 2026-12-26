@php
    $site = \App\Support\PublicShowcaseData::site();
    $disclaimer = \App\Support\PublicShowcaseData::legalDisclaimer();
@endphp

<x-layout title="Layanan Bantuan Hukum" description="Layanan bantuan hukum STH Lexora: konsultasi hukum perdata dan pidana, edukasi dan penyuluhan hukum, serta pendampingan hukum masyarakat.">
    <x-page-hero
        :image="$hero['src']"
        :image-alt="$hero['alt']"
        eyebrow="Pengabdian kepada Masyarakat"
        title="Layanan Bantuan Hukum"
        description="Mewujudkan akses terhadap keadilan melalui edukasi dan layanan bantuan hukum bagi masyarakat."
    />

    {{-- PENGANTAR --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Komitmen Kami terhadap Akses Keadilan</h2>

                @foreach ($intro as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-lg' : 'text-body-md' }} text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="lg:col-span-6">
                <div class="p-gutter-sm border border-outline-variant rounded-md bg-surface">
                    <img src="{{ asset('images/penyuluhan-hukum.png') }}" alt="Aktivitas penyuluhan dan klinik bantuan hukum STH Lexora bersama masyarakat" class="w-full aspect-[4/3] object-cover rounded-sm">
                </div>
            </div>
        </div>
    </section>

    {{-- JENIS LAYANAN --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                title="Jenis Layanan Bantuan Hukum"
                description="Informasi layanan edukasi, konsultasi awal, dan pendampingan hukum yang diselenggarakan oleh STH Lexora."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($services as $service)
                    <x-card.service :service="$service" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- ALUR AKSES --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                title="Bagaimana Mengakses Layanan?"
                description="Alur sederhana bagi masyarakat untuk memperoleh informasi dan mengakses layanan bantuan hukum STH Lexora."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($steps as $step)
                    <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md h-full">
                        <span class="font-headline text-headline-md text-gold-text tabular-nums leading-none">{{ $step['number'] }}</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $step['title'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $step['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-note icon="info">{{ $disclaimer }}</x-note>
        </div>
    </section>

    {{-- KONTAK --}}
    <section class="bg-primary text-on-primary py-section-sm lg:py-section-lg border-b-4 border-secondary">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg text-center flex flex-col items-center gap-gutter-md">
            <div class="w-14 h-0.5 bg-secondary" aria-hidden="true"></div>

            <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-on-primary text-balance">Butuh Informasi Bantuan Hukum?</h2>

            <p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">
                Hubungi STH Lexora untuk memperoleh informasi lebih lanjut mengenai layanan dan prosedur yang tersedia.
            </p>

            <div class="flex flex-col sm:flex-row sm:flex-wrap items-center justify-center gap-gutter-sm sm:gap-gutter-md font-body text-body-sm text-on-primary-container">
                <a href="{{ $site['phone_href'] }}" class="hover:text-secondary transition-colors duration-150 tabular-nums">Telepon: {{ $site['phone'] }}</a>
                <span class="hidden sm:inline" aria-hidden="true">&bull;</span>
                <a href="{{ $site['legal_email_href'] }}" class="hover:text-secondary transition-colors duration-150">Surel: {{ $site['legal_email'] }}</a>
            </div>

            <div class="pt-gutter-sm flex flex-wrap items-center justify-center gap-gutter-md">
                <a href="{{ route('home') }}#kontak"
                   class="inline-flex items-center justify-center gap-gutter-sm bg-secondary text-on-secondary hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-opacity duration-150">
                    Hubungi Kami
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
</x-layout>
