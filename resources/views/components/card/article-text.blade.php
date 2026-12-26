@props(['article'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full hover:border-secondary transition-colors duration-150">
    <div class="flex flex-col gap-gutter-sm">
        <header class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-surface-container-low border border-outline-variant text-gold-text font-label text-label-sm uppercase">{{ $article['category'] }}</span>
        </header>
        <h3 class="font-headline text-headline-sm text-on-surface">
            <a href="{{ route('artikel-hukum.show', $article['slug']) }}" class="hover:text-primary-container transition-colors duration-150">{{ $article['title'] }}</a>
        </h3>
        <p class="font-body text-body-md text-on-surface-variant">{{ $article['excerpt'] }}</p>
    </div>
    <footer class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
        <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $article['date'] }}</span>
        <a href="{{ route('artikel-hukum.show', $article['slug']) }}" class="font-label text-label-lg text-primary group-hover:text-gold-text transition-colors duration-150">Baca Artikel</a>
    </footer>
</article>
