@props(['article'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden hover:border-secondary transition-colors duration-150">
    <a href="{{ route('artikel-hukum.show', $article['slug']) }}" class="grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-7 aspect-[16/9] lg:aspect-auto bg-surface-container overflow-hidden">
            <img src="{{ asset($article['image']) }}" alt="{{ $article['image_alt'] }}" class="w-full h-full object-cover">
        </div>
        <div class="lg:col-span-5 p-gutter-lg lg:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <header class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-surface border border-outline-variant text-gold-text font-label text-label-sm uppercase">{{ $article['category'] }}</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $article['date'] }}</span>
                </header>
                <h3 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance group-hover:text-primary-container transition-colors duration-150">{{ $article['title'] }}</h3>
                <p class="font-body text-body-sm text-on-surface-variant">Oleh: {{ $article['author'] }}</p>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $article['excerpt'] }}</p>
            </div>
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary group-hover:text-gold-text transition-colors duration-150">
                Baca Artikel
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </span>
        </div>
    </a>
</article>
