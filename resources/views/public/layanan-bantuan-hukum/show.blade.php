@php
    $disclaimer = \App\Support\PublicShowcaseData::legalDisclaimer();
@endphp

<x-layout :title="$service['title']" :description="$service['short_description']">
    {{-- BREADCRUMB --}}
    <div class="bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-sm">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Layanan Bantuan Hukum', 'url' => route('layanan-bantuan-hukum.index')],
                ['label' => $service['title']],
            ]" />
        </div>
    </div>

    {{-- HERO LAYANAN --}}
    <section class="relative bg-dark-navy text-on-primary overflow-hidden border-b-4 border-secondary">
        <img src="{{ asset($service['image']) }}" alt="{{ $service['image_alt'] }}" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-dark-navy via-dark-navy/90 to-primary/75"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-section-sm lg:py-section-lg">
            <div class="max-w-3xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-8 h-px bg-secondary" aria-hidden="true"></span>
                    <span class="font-label text-label-md uppercase text-secondary tracking-wider">Layanan Bantuan Hukum</span>
                </div>

                <div class="flex items-start gap-gutter-md">
                    <div class="w-12 h-12 lg:w-14 lg:h-14 shrink-0 rounded-sm bg-primary-container border border-secondary/40 flex items-center justify-center text-secondary">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $service['icon'] }}</span>
                    </div>
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">{{ $service['title'] }}</h1>
                </div>

                <p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">{{ $service['hero_description'] }}</p>

                <div class="pt-gutter-sm">
                    <a href="{{ route('layanan-bantuan-hukum.index') }}"
                       class="inline-flex items-center gap-gutter-sm border border-secondary text-on-primary hover:bg-primary-container px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                        <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Layanan Bantuan Hukum</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ISI LAYANAN & SIDEBAR --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            {{-- Kolom utama --}}
            <article class="lg:col-span-8 flex flex-col gap-gutter-lg lg:gap-gutter-xl">
                <figure class="flex flex-col gap-gutter-sm">
                    <div class="aspect-[16/9] w-full rounded-md overflow-hidden border border-outline-variant bg-surface-container">
                        <img src="{{ asset($service['image']) }}" alt="{{ $service['image_alt'] }}" class="w-full h-full object-cover">
                    </div>
                    <figcaption class="font-body text-body-sm text-on-surface-variant">{{ $service['image_alt'] }}.</figcaption>
                </figure>

                {{-- Deskripsi layanan --}}
                <div class="flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
                        <h2 class="font-label text-label-md uppercase text-gold-text tracking-wider">Tentang Layanan</h2>
                    </div>
                    <div class="flex flex-col gap-gutter-md max-w-prose">
                        @foreach ($service['description'] as $paragraph)
                            <p class="font-body text-body-lg text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>

                {{-- Ruang lingkup --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-headline-md text-on-surface">{{ $service['scope']['title'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $service['scope']['intro'] }}</p>
                    </div>
                    <ul class="flex flex-col gap-gutter-sm">
                        @foreach ($service['scope']['items'] as $item)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-lg text-gold-text shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Persyaratan --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-headline-md text-on-surface">{{ $service['requirements']['title'] }}</h2>
                        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $service['requirements']['intro'] }}</p>
                    </div>
                    <ol class="flex flex-col gap-gutter-sm">
                        @foreach ($service['requirements']['items'] as $item)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="font-headline text-title-md text-gold-text tabular-nums shrink-0 leading-relaxed">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Jadwal layanan --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $service['schedule']['title'] }}</h2>

                    <dl class="divide-y divide-outline-variant border-t border-b border-outline-variant">
                        @foreach ($service['schedule']['items'] as $row)
                            <div class="py-gutter-sm flex flex-col sm:flex-row sm:items-start gap-gutter-xs sm:gap-gutter-md">
                                <dt class="font-label text-label-sm uppercase text-gold-text tracking-wider sm:w-44 shrink-0 sm:pt-0.5">{{ $row['label'] }}</dt>
                                <dd class="font-body text-body-md text-on-surface">{{ $row['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <x-note icon="info">{{ $service['schedule']['note'] }}</x-note>
                </div>

                {{-- Catatan penting --}}
                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-headline-sm text-on-surface">Catatan Penting</h2>
                    <ul class="flex flex-col gap-gutter-sm">
                        @foreach ($service['notes'] as $note)
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-lg text-gold-text shrink-0 mt-0.5" aria-hidden="true">info</span>
                                <span class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $note }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-md border-t border-outline-variant">
                    <a href="{{ route('layanan-bantuan-hukum.index') }}"
                       class="inline-flex items-center gap-gutter-sm border border-primary text-primary hover:bg-primary hover:text-on-primary px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Lihat Semua Layanan</span>
                    </a>
                </div>
            </article>

            {{-- Sidebar --}}
            <aside aria-label="Kontak dan alur layanan" class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg">
                {{-- Panel kontak --}}
                <div class="bg-primary text-on-primary border-t-4 border-secondary rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-secondary" aria-hidden="true">call</span>
                        <h2 class="font-headline text-headline-sm text-on-primary">{{ $service['contact']['title'] }}</h2>
                    </div>

                    <p class="font-body text-body-sm text-on-primary-container">{{ $service['contact']['person'] }}</p>

                    <div class="flex flex-col gap-gutter-sm">
                        <a href="{{ $service['contact']['phone_href'] }}"
                           class="flex items-center gap-gutter-sm bg-primary-container border border-secondary/30 hover:border-secondary rounded-sm px-gutter-md py-2.5 transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md text-secondary shrink-0" aria-hidden="true">phone</span>
                            <span class="font-body text-body-sm text-on-primary tabular-nums">{{ $service['contact']['phone'] }}</span>
                        </a>
                        <a href="{{ $service['contact']['email_href'] }}"
                           class="flex items-center gap-gutter-sm bg-primary-container border border-secondary/30 hover:border-secondary rounded-sm px-gutter-md py-2.5 transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md text-secondary shrink-0" aria-hidden="true">mail</span>
                            <span class="font-body text-body-sm text-on-primary break-all">{{ $service['contact']['email'] }}</span>
                        </a>
                    </div>

                    <p class="font-body text-body-sm text-on-primary-container">
                        Sampaikan nama lengkap, pokok persoalan, dan jadwal konsultasi yang diinginkan saat menghubungi kami.
                    </p>
                </div>

                {{-- Alur akses --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-on-surface">Alur Akses Layanan</h2>

                    <ol class="flex flex-col gap-gutter-md">
                        @foreach ($steps as $step)
                            <li class="flex items-start gap-gutter-md">
                                <span class="font-headline text-title-lg text-gold-text tabular-nums shrink-0 leading-none pt-0.5">{{ $step['number'] }}</span>
                                <div class="flex flex-col gap-gutter-xs">
                                    <span class="font-title text-title-md text-on-surface">{{ $step['title'] }}</span>
                                    <span class="font-body text-body-sm text-on-surface-variant">{{ $step['description'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    <a href="{{ route('layanan-bantuan-hukum.index') }}"
                       class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
                        <span>Pelajari Seluruh Layanan</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- LAYANAN LAINNYA --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Layanan Lainnya</h2>
                <a href="{{ route('layanan-bantuan-hukum.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
                    <span>Lihat Semua Layanan</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($others as $other)
                    <x-card.service :service="$other" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- CATATAN EDUKASI --}}
    <section class="bg-surface py-gutter-xl">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <x-note icon="info">{{ $disclaimer }}</x-note>
        </div>
    </section>
</x-layout>
