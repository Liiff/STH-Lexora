@props(['blocks' => []])

<div class="flex flex-col gap-gutter-md">
    @foreach ($blocks as $block)
        @if (($block['type'] ?? 'paragraph') === 'heading')
            <h2 class="font-headline text-headline-md text-on-surface pt-gutter-sm text-balance">{{ $block['text'] }}</h2>
        @elseif (($block['type'] ?? '') === 'quote')
            <figure class="border-l-4 border-secondary bg-surface px-gutter-lg py-gutter-md rounded-r-sm flex flex-col gap-gutter-xs">
                <blockquote class="font-headline text-headline-sm italic text-on-surface text-pretty">&ldquo;{{ $block['text'] }}&rdquo;</blockquote>
                @if (! empty($block['attribution']))
                    <figcaption class="font-label text-label-md uppercase text-gold-text">&mdash; {{ $block['attribution'] }}</figcaption>
                @endif
            </figure>
        @else
            <p class="font-body text-body-lg text-on-surface-variant leading-relaxed text-pretty">{{ $block['text'] }}</p>
        @endif
    @endforeach
</div>
