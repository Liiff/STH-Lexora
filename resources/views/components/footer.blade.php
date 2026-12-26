@php
    $site = \App\Support\PublicShowcaseData::site();
@endphp

<footer id="kontak" class="bg-dark-navy text-on-primary border-t-4 border-secondary">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm self-start">
                <x-emblem :size="36" />
                <span class="flex flex-col">
                    <span class="font-headline text-title-lg text-on-primary leading-none">STH Lexora</span>
                    <span class="font-label text-label-sm uppercase text-secondary mt-1">Sekolah Tinggi Hukum</span>
                </span>
            </a>
            <p class="font-body text-body-sm text-on-primary-container max-w-sm">
                {{ $site['description'] }}
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h2 class="font-label text-label-md uppercase text-secondary">Tautan Akademik</h2>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-primary-container">
                <li><a href="{{ route('profil') }}" class="hover:text-secondary transition-colors duration-150">Profil Institusi</a></li>
                <li><a href="{{ route('program-studi.index') }}" class="hover:text-secondary transition-colors duration-150">Program Studi</a></li>
                <li><a href="{{ route('fasilitas') }}" class="hover:text-secondary transition-colors duration-150">Fasilitas &amp; Perpustakaan</a></li>
                <li><a href="{{ route('layanan-bantuan-hukum.index') }}" class="hover:text-secondary transition-colors duration-150">Bantuan Hukum Publik</a></li>
                <li><a href="{{ route('artikel-hukum.index') }}" class="hover:text-secondary transition-colors duration-150">Jurnal &amp; Artikel Hukum</a></li>
                <li><a href="{{ route('berita.index') }}" class="hover:text-secondary transition-colors duration-150">Berita &amp; Pengumuman</a></li>
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h2 class="font-label text-label-md uppercase text-secondary">Kontak &amp; Kampus</h2>
            <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-primary-container">
                <p>{{ $site['address'] }}</p>
                <p class="tabular-nums">Telepon: <a href="{{ $site['phone_href'] }}" class="hover:text-secondary transition-colors duration-150">{{ $site['phone'] }}</a></p>
                <p>Surel: <a href="{{ $site['email_href'] }}" class="hover:text-secondary transition-colors duration-150">{{ $site['email'] }}</a></p>
                <p>Bantuan hukum: <a href="{{ $site['legal_email_href'] }}" class="hover:text-secondary transition-colors duration-150">{{ $site['legal_email'] }}</a></p>
            </div>
            <div class="flex items-center gap-gutter-md pt-gutter-sm">
                @foreach ($site['socials'] as $social)
                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                       aria-label="{{ $social['label'] }} STH Lexora"
                       class="font-label text-label-sm text-secondary hover:text-on-primary transition-colors duration-150">
                        {{ $social['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="border-t border-primary-container">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm font-body text-body-sm text-on-primary-container">
            <span>&copy; 2026 Sekolah Tinggi Hukum Lexora. Seluruh Hak Cipta Dilindungi.</span>
            <span class="text-on-primary-container/80">Membangun Integritas, Menegakkan Keadilan.</span>
        </div>
    </div>
</footer>
