@php
    $shareUrl = request()->url();
    $shareText = $article['title'];
    $disclaimer = \App\Support\PublicShowcaseData::articleDisclaimer();
@endphp

<x-layout :title="$article['title']" :description="$article['excerpt']">
    {{-- BREADCRUMB & HEADER ARTIKEL --}}
    <section class="bg-surface-container-lowest border-b border-outline-variant py-section-sm">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg">
            <div class="mb-gutter-lg">
                <x-breadcrumb :items="[
                    ['label' => 'Beranda', 'url' => route('home')],
                    ['label' => 'Artikel Hukum', 'url' => route('artikel-hukum.index')],
                    ['label' => 'Detail Artikel'],
                ]" />
            </div>

            <div class="max-w-4xl flex flex-col gap-gutter-md">
                <div>
                    <span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-surface-container-low border border-outline-variant text-gold-text font-label text-label-md uppercase">{{ $article['category'] }}</span>
                </div>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">{{ $article['title'] }}</h1>

                <p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $article['lead'] }}</p>

                <div class="pt-gutter-sm flex flex-wrap items-center gap-gutter-sm sm:gap-gutter-md font-body text-body-sm text-on-surface-variant border-t border-outline-variant">
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-md text-gold-text" aria-hidden="true">person</span>
                        <span>{{ $article['author'] }}</span>
                    </div>
                    <span class="hidden sm:inline text-outline-variant" aria-hidden="true">&bull;</span>
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-md text-gold-text" aria-hidden="true">calendar_today</span>
                        <time datetime="{{ $article['date_iso'] }}" class="tabular-nums">{{ $article['date'] }}</time>
                    </div>
                    <span class="hidden sm:inline text-outline-variant" aria-hidden="true">&bull;</span>
                    <div class="flex items-center gap-gutter-xs">
                        <span class="material-symbols-outlined text-title-md text-gold-text" aria-hidden="true">schedule</span>
                        <span class="tabular-nums">{{ $article['reading_time'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ISI ARTIKEL --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-4xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <figure class="flex flex-col gap-gutter-sm">
                <div class="aspect-[16/9] w-full rounded-md overflow-hidden border border-outline-variant bg-surface-container">
                    <img src="{{ asset($article['image']) }}" alt="{{ $article['image_alt'] }}" class="w-full h-full object-cover">
                </div>
                <figcaption class="font-body text-body-sm text-on-surface-variant">{{ $article['image_alt'] }}.</figcaption>
            </figure>

            <article class="max-w-prose flex flex-col gap-gutter-lg text-on-surface">
                @foreach ($article['sections'] as $section)
                    <div class="flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-md text-on-surface text-balance">{{ $section['heading'] }}</h2>

                        @foreach ($section['paragraphs'] as $paragraph)
                            <p class="font-body text-body-md text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                        @endforeach

                        @if (! empty($section['quote']))
                            <blockquote class="my-gutter-sm pl-gutter-lg pr-gutter-lg py-gutter-md border-l-4 border-secondary bg-surface-container-lowest rounded-r-md border-t border-r border-b border-outline-variant flex flex-col gap-gutter-xs">
                                <p class="font-headline italic text-headline-sm text-on-surface text-pretty">&ldquo;{{ $section['quote']['text'] }}&rdquo;</p>
                                @if (! empty($section['quote']['attribution']))
                                    <footer class="font-label text-label-sm uppercase text-gold-text">&mdash; {{ $section['quote']['attribution'] }}</footer>
                                @endif
                            </blockquote>
                        @endif
                    </div>
                @endforeach
            </article>

            {{-- INFORMASI PENULIS --}}
            <section aria-label="Informasi Penulis" class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col sm:flex-row items-start sm:items-center gap-gutter-md">
                <div class="w-16 h-16 rounded-full bg-primary text-secondary border border-secondary/40 flex items-center justify-center shrink-0" aria-hidden="true">
                    <span class="font-headline text-headline-sm">{{ $article['author_initials'] }}</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase text-gold-text">Tentang Penulis</span>
                    <h3 class="font-headline text-headline-sm text-on-surface">{{ $article['author'] }}</h3>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $article['author_role'] }}</p>
                </div>
            </section>

            {{-- AKSI ARTIKEL --}}
            <div class="pt-gutter-md border-t border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <a href="{{ route('artikel-hukum.index') }}"
                   class="inline-flex items-center justify-center gap-gutter-xs border border-primary text-primary hover:bg-primary hover:text-on-primary px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150 self-start">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Artikel Hukum</span>
                </a>

                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="font-label text-label-sm uppercase text-on-surface-variant mr-gutter-xs">Bagikan Artikel:</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke LinkedIn"
                       class="inline-flex items-center justify-center px-gutter-sm py-1.5 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-secondary font-label text-label-sm transition-colors duration-150">LinkedIn</a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke X"
                       class="inline-flex items-center justify-center px-gutter-sm py-1.5 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-secondary font-label text-label-sm transition-colors duration-150">X</a>
                    <a href="https://wa.me/?text={{ urlencode($shareText . ' ' . $shareUrl) }}" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke WhatsApp"
                       class="inline-flex items-center justify-center px-gutter-sm py-1.5 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:border-secondary font-label text-label-sm transition-colors duration-150">WhatsApp</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ARTIKEL TERKAIT --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">Artikel Terkait</h2>
                <a href="{{ route('artikel-hukum.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
                    <span>Lihat Semua Artikel</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($related as $relatedArticle)
                    <x-card.article-related :article="$relatedArticle" />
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
