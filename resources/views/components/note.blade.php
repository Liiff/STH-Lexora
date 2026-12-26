@props(['icon' => 'info'])

<div {{ $attributes->merge(['class' => 'flex items-start gap-gutter-sm bg-surface-container-low border border-outline-variant rounded-sm px-gutter-md py-gutter-sm']) }}>
    <span class="material-symbols-outlined text-title-lg text-gold-text mt-0.5 shrink-0" aria-hidden="true">{{ $icon }}</span>
    <p class="font-body text-body-sm text-on-surface-variant">{{ $slot }}</p>
</div>
