@props([
    'items' => [],
    'tone' => 'light',
])

<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm {{ $tone === 'dark' ? 'text-on-primary-container' : 'text-on-surface-variant' }}">
    @foreach ($items as $item)
        @if (! empty($item['url']))
            <a href="{{ $item['url'] }}" class="transition-colors duration-150 {{ $tone === 'dark' ? 'hover:text-on-primary' : 'hover:text-on-surface' }}">{{ $item['label'] }}</a>
        @else
            <span class="font-medium {{ $tone === 'dark' ? 'text-on-primary' : 'text-on-surface' }}" aria-current="page">{{ $item['label'] }}</span>
        @endif

        @if (! $loop->last)
            <span class="{{ $tone === 'dark' ? 'text-secondary/70' : 'text-outline' }}" aria-hidden="true">&gt;</span>
        @endif
    @endforeach
</nav>
