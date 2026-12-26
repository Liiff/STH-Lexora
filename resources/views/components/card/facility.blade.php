@props(['facility'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col h-full transition-colors duration-150 {{ $facility['prominent'] ? 'border-t-4 border-t-secondary' : 'hover:border-secondary' }}">
    <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low border-b border-outline-variant">
        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] }}" loading="lazy" class="w-full h-full object-cover">
    </div>

    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        @if ($facility['prominent'])
            <span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-sm bg-surface-container-low border border-outline-variant text-gold-text font-label text-label-sm uppercase">{{ $facility['category'] }}</span>
            <h3 class="font-display text-headline-md text-on-surface">{{ $facility['name'] }}</h3>
            <p class="font-body text-body-md text-on-surface-variant leading-relaxed text-pretty">{{ $facility['description'] }}</p>
        @else
            <span class="font-label text-label-sm uppercase text-gold-text">{{ $facility['category'] }}</span>
            <h3 class="font-headline text-headline-sm text-on-surface">{{ $facility['name'] }}</h3>
            <p class="font-body text-body-md text-on-surface-variant leading-relaxed text-pretty">{{ $facility['description'] }}</p>
        @endif
    </div>
</article>
