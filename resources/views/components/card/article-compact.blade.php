@props(['article'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-secondary transition-colors duration-150">
    <span class="font-label text-label-sm uppercase text-gold-text">{{ $article['category'] }}</span>
    <h3 class="font-headline text-headline-sm text-on-surface">
        <a href="{{ route('artikel-hukum.show', $article['slug']) }}" class="hover:text-primary-container transition-colors duration-150">{{ $article['title'] }}</a>
    </h3>
    <p class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $article['author'] }} &bull; {{ $article['date'] }}</p>
    <a href="{{ route('artikel-hukum.show', $article['slug']) }}" class="mt-auto pt-gutter-sm inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary group-hover:text-gold-text transition-colors duration-150">
        Baca Selengkapnya
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
    </a>
</article>
