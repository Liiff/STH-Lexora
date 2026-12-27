@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => 'Tindakan ini tidak dapat dibatalkan.',
    'label' => 'Hapus',
])

@php
    $modalId = 'confirm-'.\Illuminate\Support\Str::random(8);
@endphp

<div x-data="{ confirming: false }" class="inline-flex">
    <button type="button" @click="confirming = true" class="font-label text-label-md text-error transition-colors duration-150 hover:text-error/80 hover:underline">
        {{ $label }}
    </button>

    <template x-teleport="body">
        <div x-show="confirming" x-cloak
             @keydown.escape.window="confirming = false"
             class="fixed inset-0 z-[70] flex items-center justify-center bg-dark-navy/60 p-gutter-md"
             role="dialog" aria-modal="true" aria-labelledby="{{ $modalId }}">
            <div @click.outside="confirming = false" class="w-full max-w-md rounded-md border border-outline-variant bg-surface-container-lowest p-gutter-lg shadow-xl">
                <div class="flex items-start gap-gutter-sm">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-error/10 text-error">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">delete</span>
                    </span>
                    <div class="flex flex-col gap-gutter-xs">
                        <h3 id="{{ $modalId }}" class="font-headline text-headline-sm text-on-surface">{{ $title }}</h3>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $message }}</p>
                    </div>
                </div>

                <div class="mt-gutter-lg flex flex-wrap justify-end gap-gutter-sm">
                    <button type="button" @click="confirming = false" class="btn-secondary" x-ref="cancel">Batal</button>
                    <form method="POST" action="{{ $action }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                            <span>Ya, Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
