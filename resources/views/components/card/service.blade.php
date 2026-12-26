@props(['service'])

<article class="group bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-lg h-full hover:border-secondary transition-colors duration-150">
    <div class="flex flex-col gap-gutter-md">
        <div class="w-12 h-12 rounded-sm bg-surface-container-low border border-outline-variant flex items-center justify-center text-primary">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $service['icon'] }}</span>
        </div>
        <div class="flex flex-col gap-gutter-xs">
            <h3 class="font-headline text-headline-sm text-on-surface">{{ $service['title'] }}</h3>
            <p class="font-body text-body-md text-on-surface-variant leading-relaxed text-pretty">{{ $service['short_description'] }}</p>
        </div>
    </div>

    <div class="pt-gutter-md border-t border-outline-variant">
        <a href="{{ route('layanan-bantuan-hukum.show', $service['slug']) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:text-gold-text transition-colors duration-150">
            <span>Lihat Detail</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </div>
</article>
