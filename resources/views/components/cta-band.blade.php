@props([
    'title',
    'description',
    'primaryLabel',
    'primaryHref',
    'secondaryLabel' => null,
    'secondaryHref' => null,
])

<section class="bg-primary text-on-primary py-section-lg border-b-4 border-secondary">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
        <div class="max-w-2xl flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-primary text-balance">{{ $title }}</h2>
            <p class="font-body text-body-lg text-on-primary-container text-pretty">{{ $description }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
            <a href="{{ $primaryHref }}"
               class="inline-flex items-center justify-center gap-gutter-sm bg-secondary text-on-secondary hover:opacity-90 px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-opacity duration-150">
                <span>{{ $primaryLabel }}</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>

            @if ($secondaryLabel && $secondaryHref)
                <a href="{{ $secondaryHref }}"
                   class="inline-flex items-center justify-center gap-gutter-sm border border-secondary text-on-primary hover:bg-primary-container px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                    <span>{{ $secondaryLabel }}</span>
                    <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">arrow_forward</span>
                </a>
            @endif
        </div>
    </div>
</section>
