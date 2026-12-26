@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
    'level' => 'h2',
])

<div class="{{ $align === 'center' ? 'mx-auto text-center items-center max-w-2xl' : 'max-w-2xl' }} flex flex-col gap-gutter-sm">
    @if ($eyebrow)
        <div class="flex items-center gap-gutter-sm {{ $align === 'center' ? 'justify-center' : '' }}">
            <span class="w-6 h-px bg-secondary" aria-hidden="true"></span>
            <span class="font-label text-label-md uppercase text-gold-text tracking-wider">{{ $eyebrow }}</span>
        </div>
    @endif

    <{{ $level }} class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">{{ $title }}</{{ $level }}>

    @if ($description)
        <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $description }}</p>
    @endif

    {{ $slot }}
</div>
