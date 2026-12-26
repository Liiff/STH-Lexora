@php
    $site = \App\Support\PublicShowcaseData::site();
    $navigation = \App\Support\PublicShowcaseData::navigation();
    $currentRoute = request()->route()?->getName() ?? 'home';

    $isActive = function (array $item) use ($currentRoute): bool {
        if ($item['key'] === 'pengumuman') {
            return false;
        }

        if ($item['route'] === 'home') {
            return $currentRoute === 'home';
        }

        return $currentRoute === $item['route']
            || str_starts_with($currentRoute, preg_replace('/\.index$/', '.', $item['route']));
    };
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg h-16 lg:h-20 flex items-center justify-between gap-gutter-md">
        {{-- Identitas institusi --}}
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0" aria-label="{{ $site['full_name'] }} — Beranda">
            <x-emblem :size="36" class="lg:hidden" />
            <x-emblem :size="40" class="hidden lg:block" />
            <span class="flex flex-col">
                <span class="font-headline text-title-md lg:text-title-lg text-on-surface leading-none">STH Lexora</span>
                <span class="font-label text-label-sm uppercase text-gold-text mt-1">Sekolah Tinggi Hukum</span>
            </span>
        </a>

        {{-- Navigasi desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-x-3 xl:gap-x-gutter-md">
            @foreach ($navigation as $item)
                @php
                    $active = $isActive($item);
                    $href = route($item['route']) . (isset($item['fragment']) ? '#' . $item['fragment'] : '');
                @endphp
                <a href="{{ $href }}"
                   @if ($active) aria-current="page" @endif
                   class="font-body text-body-sm font-medium py-1 border-b-2 whitespace-nowrap transition-colors duration-150 {{ $active ? 'text-on-surface border-secondary' : 'text-on-surface-variant hover:text-on-surface border-transparent' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- CTA & tombol menu mobile --}}
        <div class="flex items-center gap-gutter-sm shrink-0">
            <a href="{{ route('home') }}#kontak"
               class="hidden xl:inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary px-gutter-md py-2.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                Hubungi Kami
            </a>

            <button type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-menu"
                    :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    aria-label="Buka menu navigasi"
                    class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded-sm border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low transition-colors duration-150">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    {{-- Drawer navigasi mobile --}}
    <div id="mobile-menu"
         x-show="open"
         x-cloak
         x-transition.opacity.duration.200ms
         class="xl:hidden bg-surface-container-lowest border-t border-outline-variant px-gutter-md lg:px-gutter-lg py-gutter-md max-h-[calc(100vh-4rem)] overflow-y-auto">
        <nav aria-label="Navigasi Mobile" class="flex flex-col gap-gutter-xs">
            @foreach ($navigation as $item)
                @php
                    $active = $isActive($item);
                    $href = route($item['route']) . (isset($item['fragment']) ? '#' . $item['fragment'] : '');
                @endphp
                <a href="{{ $href }}"
                   @click="open = false"
                   @if ($active) aria-current="page" @endif
                   class="font-body text-body-md py-2.5 px-gutter-sm rounded-sm transition-colors duration-150 {{ $active ? 'font-semibold text-on-surface bg-surface-container-low border-l-2 border-secondary' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach

            <a href="{{ route('home') }}#kontak"
               @click="open = false"
               class="mt-gutter-sm inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-container px-gutter-md py-3 rounded-sm font-label text-label-lg transition-colors duration-150">
                Hubungi Kami
            </a>
        </nav>
    </div>
</header>
