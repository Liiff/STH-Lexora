@props(['announcement', 'detailed' => false])

<article {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row gap-gutter-md ' . ($detailed ? 'sm:items-start py-gutter-lg' : 'sm:items-center py-gutter-md')]) }}>
    <div class="w-28 shrink-0 flex flex-col border-l-2 pl-gutter-sm {{ ! empty($announcement['is_new']) ? 'border-secondary' : 'border-outline-variant' }}">
        <span class="font-headline text-headline-sm text-on-surface tabular-nums leading-none">{{ $announcement['day'] }}</span>
        <span class="font-label text-label-sm uppercase text-on-surface-variant mt-1">{{ $announcement['month_year'] }}</span>
    </div>

    <div class="flex-1 flex flex-col gap-gutter-xs">
        <div class="flex flex-wrap items-center gap-gutter-sm">
            @if (! empty($announcement['is_new']))
                <span class="inline-block w-2 h-2 rounded-full bg-secondary" role="status" aria-label="Baru"></span>
            @endif
            <span class="font-label text-label-sm uppercase {{ ! empty($announcement['is_new']) ? 'text-gold-text' : 'text-on-surface-variant' }}">{{ $announcement['category'] }}</span>
        </div>

        <h3 class="font-title {{ $detailed ? 'text-title-lg' : 'text-title-md' }} text-on-surface">
            @if ($detailed)
                <a href="{{ route('berita.show', $announcement['slug']) }}" class="hover:text-primary-container transition-colors duration-150">{{ $announcement['title'] }}</a>
            @else
                <a href="{{ route('berita.show', $announcement['slug']) }}" class="hover:text-primary-container transition-colors duration-150">{{ $announcement['title'] }}</a>
            @endif
        </h3>

        @if ($detailed)
            <p class="font-body text-body-md text-on-surface-variant">{{ $announcement['excerpt'] }}</p>
            <a href="{{ route('berita.show', $announcement['slug']) }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150 self-start">
                Lihat Detail
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        @endif
    </div>
</article>
