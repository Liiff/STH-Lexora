<x-layout title="Halaman Tidak Ditemukan" description="Halaman yang Anda cari tidak tersedia atau telah dipindahkan.">
    <section class="bg-surface py-section-lg">
        <div class="max-w-3xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col items-center text-center gap-gutter-md">
            <div class="flex items-center gap-gutter-sm" aria-hidden="true">
                <x-emblem :size="48" />
            </div>
            <span class="font-label text-label-md uppercase text-gold-text tracking-wider">Kesalahan 404</span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">Halaman Tidak Ditemukan</h1>
            <p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">
                Halaman yang Anda cari tidak tersedia, telah dipindahkan, atau alamatnya tidak sesuai. Silakan kembali ke beranda atau jelajahi halaman lain melalui navigasi di atas.
            </p>
            <div class="pt-gutter-sm flex flex-wrap items-center justify-center gap-gutter-md">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md text-secondary" aria-hidden="true">home</span>
                    <span>Kembali ke Beranda</span>
                </a>
                <a href="{{ route('berita.index') }}"
                   class="inline-flex items-center justify-center gap-gutter-sm border border-primary text-primary hover:bg-primary hover:text-on-primary px-gutter-lg py-3.5 rounded-sm font-label text-label-lg transition-colors duration-150">
                    <span>Berita &amp; Pengumuman</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
</x-layout>
