@props(['article'])

<article class="group bg-surface border border-outline-variant rounded-md overflow-hidden flex flex-col h-full hover:border-secondary transition-colors duration-150">
    <a href="{{ route('artikel-hukum.show', $article['slug']) }}" class="flex flex-col h-full">
        <div class="aspect-[4/3] w-full bg-surface-container overflow-hidden">
            <img src="{{ asset($article['image']) }}" alt="{{ $article['image_alt'] }}" loading="lazy" class="w-full h-full object-cover">
        </div>
        <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <header class="flex items-center gap-gutter-sm">
                <span class="font-label text-label-sm uppercase text-gold-text">{{ $article['category'] }}</span>
            </header>
            <h3 class="font-headline text-headline-sm text-on-surface text-balance group-hover:text-primary-container transition-colors duration-150">{{ $article['title'] }}</h3>
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">
                {{ $article['author'] }} <span aria-hidden="true">&bull;</span> {{ $article['date'] }}
            </p>
            <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $article['excerpt'] }}</p>
        </div>
        <div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary group-hover:text-gold-text transition-colors duration-150">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </span>
        </div>
    </a>
</article>
