@props(['size' => 40])

<svg {{ $attributes->merge(['class' => 'shrink-0']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect x="2" y="2" width="36" height="36" rx="4" fill="#14243A" stroke="#C5A15B" stroke-width="1.5"></rect>
    <path d="M20 9V31M13 14H27M13 14L10 22H16L13 14ZM27 14L24 22H30L27 14ZM15 31H25" stroke="#C5A15B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
