@props(['program'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col h-full hover:border-secondary transition-colors duration-150">
    <div class="aspect-[16/10] w-full overflow-hidden bg-surface-container-low border-b border-outline-variant">
        <img src="{{ asset($program['image']) }}" alt="{{ $program['image_alt'] }}" loading="lazy" class="w-full h-full object-cover">
    </div>

    <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-surface-container-low border border-outline-variant text-gold-text font-label text-label-sm uppercase">{{ $program['degree'] }}</span>
            </div>

            <h3 class="font-display text-headline-md text-on-surface">{{ $program['name'] }}</h3>

            <p class="font-body text-body-md text-on-surface-variant leading-relaxed text-pretty">{{ $program['description'] }}</p>
        </div>

        <div class="pt-gutter-md border-t border-outline-variant flex items-center justify-between">
            <a href="{{ route('program-studi.show', $program['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
                <span>Lihat Detail</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
