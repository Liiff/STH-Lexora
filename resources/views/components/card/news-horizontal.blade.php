@props(['news'])

<article {{ $attributes->merge(['class' => 'group bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden hover:border-secondary transition-colors duration-150 h-full']) }}>
    <a href="{{ route('berita.show', $news['slug']) }}" class="grid grid-cols-1 sm:grid-cols-5 h-full">
        <div class="sm:col-span-2 aspect-[4/3] sm:aspect-auto bg-surface-container overflow-hidden">
            <img src="{{ asset($news['image']) }}" alt="{{ $news['image_alt'] }}" loading="lazy" class="w-full h-full object-cover">
        </div>
        <div class="sm:col-span-3 p-gutter-md flex flex-col justify-center gap-gutter-xs">
            <header class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-label text-label-sm uppercase text-gold-text">{{ $news['category'] }}</span>
                <span class="text-outline-variant" aria-hidden="true">&bull;</span>
                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $news['date_short'] }}</span>
            </header>
            <h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary-container transition-colors duration-150">{{ $news['title'] }}</h3>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $news['excerpt'] }}</p>
        </div>
    </a>
</article>
