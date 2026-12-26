@props(['news'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden hover:border-secondary transition-colors duration-150 h-full">
    <a href="{{ route('berita.show', $news['slug']) }}" class="flex flex-col h-full">
        <div class="aspect-[16/9] w-full bg-surface-container overflow-hidden">
            <img src="{{ asset($news['image']) }}" alt="{{ $news['image_alt'] }}" loading="lazy" class="w-full h-full object-cover">
        </div>
        <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-sm">
                <header class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="font-label text-label-md uppercase text-gold-text">{{ $news['category'] }}</span>
                    <span class="text-outline-variant" aria-hidden="true">&bull;</span>
                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $news['date'] }}</span>
                </header>
                <h3 class="font-headline text-headline-md text-on-surface group-hover:text-primary-container transition-colors duration-150 text-balance">{{ $news['title'] }}</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $news['excerpt'] }}</p>
            </div>
            <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary group-hover:text-gold-text transition-colors duration-150">
                Baca Selengkapnya
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </span>
        </div>
    </a>
</article>
