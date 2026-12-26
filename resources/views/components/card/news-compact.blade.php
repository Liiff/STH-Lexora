@props(['news'])

<article class="group py-gutter-md border-b border-outline-variant last:border-b-0">
    <a href="{{ route('berita.show', $news['slug']) }}" class="flex flex-col gap-gutter-xs">
        <header class="flex flex-wrap items-center gap-gutter-sm">
            <span class="font-label text-label-sm uppercase text-gold-text">{{ $news['category'] }}</span>
            <span class="text-outline-variant" aria-hidden="true">&bull;</span>
            <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $news['date_short'] }}</span>
        </header>
        <h3 class="font-headline text-title-md text-on-surface leading-snug group-hover:text-primary-container transition-colors duration-150">{{ $news['title'] }}</h3>
    </a>
</article>
