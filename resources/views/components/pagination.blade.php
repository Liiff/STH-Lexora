@props([
    'itemLabel' => 'item',
])

{{-- Kontrol paginasi client-side; dirender di dalam scope x-data milik window.contentDirectory(). --}}
<nav aria-label="Navigasi halaman daftar" x-show="totalPages > 1" x-cloak class="flex flex-wrap items-center justify-center gap-gutter-sm pt-gutter-sm">
    <button type="button" @click="prev()" :disabled="page === 1"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded-sm border border-outline-variant font-label text-label-lg transition-colors duration-150 disabled:opacity-40 disabled:cursor-not-allowed"
            :class="page === 1 ? 'bg-surface-container-low text-on-surface-variant' : 'bg-surface-container-lowest text-on-surface hover:border-secondary'">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
        <span class="hidden sm:inline">Sebelumnya</span>
        <span class="sr-only sm:hidden">Sebelumnya</span>
    </button>

    <div class="flex items-center gap-gutter-xs">
        <template x-for="n in totalPages" :key="n">
            <button type="button" @click="goTo(n)" x-text="n"
                    :aria-current="page === n ? 'page' : null"
                    :aria-label="'Halaman ' + n"
                    class="inline-flex items-center justify-center min-w-10 h-10 px-gutter-sm rounded-sm border font-label text-label-lg tabular-nums transition-colors duration-150"
                    :class="page === n ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:border-secondary hover:text-on-surface'"></button>
        </template>
    </div>

    <button type="button" @click="next()" :disabled="page >= totalPages"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-2.5 rounded-sm border border-outline-variant font-label text-label-lg transition-colors duration-150 disabled:opacity-40 disabled:cursor-not-allowed"
            :class="page >= totalPages ? 'bg-surface-container-low text-on-surface-variant' : 'bg-surface-container-lowest text-on-surface hover:border-secondary'">
        <span class="hidden sm:inline">Berikutnya</span>
        <span class="sr-only sm:hidden">Berikutnya</span>
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
    </button>
</nav>
