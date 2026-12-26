@php
    $careerCount = count($program['careers']);
@endphp

<x-layout :title="$program['name']" :description="$program['hero_description']">
    {{-- BREADCRUMB --}}
    <div class="bg-surface-container-low border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-sm">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Program Studi', 'url' => route('program-studi.index')],
                ['label' => $program['name']],
            ]" />
        </div>
    </div>

    {{-- HERO PROGRAM STUDI --}}
    <section class="relative bg-dark-navy text-on-primary overflow-hidden border-b-4 border-secondary">
        <img src="{{ asset($program['image']) }}" alt="{{ $program['image_alt'] }}" class="absolute inset-0 w-full h-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-r from-dark-navy via-dark-navy/90 to-primary/75"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-section-sm lg:py-section-lg">
            <div class="max-w-3xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-8 h-px bg-secondary" aria-hidden="true"></span>
                    <span class="font-label text-label-md uppercase text-secondary tracking-wider">{{ $program['eyebrow'] }}</span>
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">{{ $program['name'] }}</h1>
                    <p class="font-headline text-headline-sm text-secondary">{{ $program['degree_full'] }}</p>
                </div>

                <p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">{{ $program['hero_description'] }}</p>

                <div class="pt-gutter-sm">
                    <a href="{{ route('program-studi.index') }}"
                       class="inline-flex items-center gap-gutter-sm border border-secondary text-on-primary hover:bg-primary-container px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                        <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Program Studi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- TENTANG PROGRAM STUDI --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{{ $program['overview_title'] }}</h2>

                    @foreach ($program['about'] as $index => $paragraph)
                        <p class="font-body {{ $index === 0 ? 'text-body-lg' : 'text-body-md' }} text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="lg:col-span-6">
                    <div class="p-gutter-sm border border-outline-variant rounded-md bg-surface">
                        <img src="{{ asset($program['image']) }}" alt="{{ $program['image_alt'] }}" loading="lazy" class="w-full aspect-[4/3] object-cover rounded-sm">
                    </div>
                </div>
            </div>

            {{-- Ringkasan program --}}
            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md mt-gutter-lg lg:mt-gutter-xl pt-gutter-lg border-t border-outline-variant">
                @foreach ($program['facts'] as $fact)
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm uppercase text-gold-text tracking-wider">{{ $fact['label'] }}</dt>
                        <dd class="font-headline text-title-lg text-on-surface">{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- BIDANG PEMBELAJARAN / PEMINATAN --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading :title="$program['fields_title']" :description="$program['fields_intro']" />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($program['fields'] as $field)
                    <article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md h-full">
                        <div class="w-12 h-12 rounded-sm bg-surface-container-low border border-outline-variant flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $field['icon'] }}</span>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $field['title'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $field['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KOMPETENSI LULUSAN --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading :title="$program['competencies_title']" :description="$program['competencies_intro']" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($program['competencies'] as $competency)
                    <article class="bg-surface border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md h-full">
                        <span class="font-headline text-headline-md text-gold-text tabular-nums shrink-0 leading-none">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-title-lg text-on-surface">{{ $competency['title'] }}</h3>
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed">{{ $competency['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROSPEK KARIER --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
                    <span class="font-label text-label-md uppercase text-gold-text tracking-wider">Lulusan Siap Kerja</span>
                </div>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{{ $program['careers_title'] }}</h2>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $program['careers_intro'] }}</p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                @foreach ($program['careers'] as $career)
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex items-center gap-gutter-sm {{ $careerCount % 2 === 1 && $loop->last ? 'sm:col-span-2' : '' }}">
                        <span class="material-symbols-outlined text-title-lg text-gold-text shrink-0" aria-hidden="true">{{ $career['icon'] }}</span>
                        <span class="font-headline text-title-md text-on-surface">{{ $career['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- AJAKAN --}}
    <section class="bg-primary text-on-primary py-section-sm lg:py-section-lg border-b-4 border-secondary">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg text-center flex flex-col items-center gap-gutter-md">
            <div class="w-14 h-0.5 bg-secondary" aria-hidden="true"></div>
            <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-on-primary text-balance">Bangun Masa Depan Bersama STH Lexora</h2>
            <p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">
                Tempuh pendidikan hukum yang bermutu, berlandaskan integritas akademik, dan relevan dengan tantangan penegakan keadilan masa kini.
            </p>
            <div class="pt-gutter-sm flex flex-wrap items-center justify-center gap-gutter-md">
                <a href="{{ route('program-studi.index') }}"
                   class="inline-flex items-center justify-center gap-gutter-sm bg-secondary text-on-secondary hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-opacity duration-150">
                    Jelajahi Program Studi
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
                <a href="{{ route('layanan-bantuan-hukum.index') }}"
                   class="inline-flex items-center justify-center gap-gutter-sm border border-secondary text-on-primary hover:bg-primary-container px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                    Layanan Bantuan Hukum
                    <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
</x-layout>
