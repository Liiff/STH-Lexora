@props([
    'image' => null,
    'imageAlt' => '',
    'eyebrow' => null,
    'title',
    'description' => null,
    'compact' => false,
    'imageOpacity' => 'opacity-35',
])

<section class="relative bg-dark-navy text-on-primary overflow-hidden border-b-4 border-secondary">
    @if ($image)
        <img src="{{ asset($image) }}" alt="{{ $imageAlt }}" class="absolute inset-0 w-full h-full object-cover {{ $imageOpacity }}">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-dark-navy via-dark-navy/90 to-primary/75"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg {{ $compact ? 'py-section-sm lg:py-16' : 'py-section-sm lg:py-section-lg' }} grid grid-cols-1 {{ isset($aside) ? 'lg:grid-cols-12 gap-gutter-lg items-center' : '' }}">
        <div class="{{ isset($aside) ? 'lg:col-span-8' : 'max-w-3xl' }} flex flex-col gap-gutter-md">
            {{ $breadcrumb ?? '' }}

            @if ($eyebrow)
                <div class="flex items-center gap-gutter-sm">
                    <span class="w-8 h-px bg-secondary" aria-hidden="true"></span>
                    <span class="font-label text-label-md uppercase text-secondary tracking-wider">{{ $eyebrow }}</span>
                </div>
            @endif

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-primary text-balance">{{ $title }}</h1>

            @if ($description)
                <p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">{{ $description }}</p>
            @endif

            {{ $slot }}
        </div>

        @isset($aside)
            <div class="hidden lg:flex lg:col-span-4 justify-end">
                {{ $aside }}
            </div>
        @endisset
    </div>
</section>
