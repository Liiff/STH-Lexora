@php
    $supportingIntro = 'Sarana utama dan ruang pendukung pembelajaran yang tersedia bagi seluruh sivitas akademika STH Lexora.';
@endphp

<x-layout title="Fasilitas Kampus" description="Fasilitas kampus Sekolah Tinggi Hukum Lexora: perpustakaan hukum, moot court, ruang perkuliahan, laboratorium komputer, auditorium, dan ruang diskusi mahasiswa.">
    <x-page-hero
        :image="$hero['src']"
        :image-alt="$hero['alt']"
        title="Fasilitas Kampus"
        description="Lingkungan akademik yang mendukung proses pembelajaran, penelitian, dan pengembangan potensi mahasiswa."
    />

    {{-- PENGANTAR --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-5">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Fasilitas untuk Mendukung Keunggulan Akademik</h2>
            </div>
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                @foreach ($intro as $index => $paragraph)
                    <p class="font-body {{ $index === 0 ? 'text-body-lg' : 'text-body-md' }} text-on-surface-variant leading-relaxed text-pretty">{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- GALERI FASILITAS --}}
    <section class="bg-surface py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-lg lg:gap-gutter-xl">
            <x-section-heading
                title="Jelajahi Fasilitas Kami"
                :description="$supportingIntro"
            />

            {{-- Fasilitas utama --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg lg:gap-gutter-xl items-stretch">
                @foreach ($prominent as $facility)
                    <x-card.facility :facility="$facility" />
                @endforeach
            </div>

            {{-- Fasilitas pendukung --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                @foreach ($supporting as $facility)
                    <x-card.facility :facility="$facility" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- SUASANA KAMPUS --}}
    <section class="bg-surface-container-lowest py-section-sm lg:py-section-lg border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-7">
                <div class="p-gutter-sm border border-outline-variant rounded-md bg-surface">
                    <img src="{{ asset($cultureImage['src']) }}" alt="{{ $cultureImage['alt'] }}" loading="lazy" class="w-full aspect-[16/10] object-cover rounded-sm">
                </div>
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="w-10 h-0.5 bg-secondary" aria-hidden="true"></div>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface text-balance">Ruang Tumbuh dan Berkarya</h2>
                <p class="font-body text-body-lg text-on-surface-variant leading-relaxed text-pretty">
                    Lingkungan kampus STH Lexora dirancang sebagai ruang pertemuan gagasan, kolaborasi riset lintas angkatan, serta pengembangan kegiatan kemahasiswaan yang aktif dan inklusif.
                </p>
                <p class="font-body text-body-md text-on-surface-variant leading-relaxed text-pretty">
                    Di antara ruang kuliah, taman kampus, dan forum diskusi ilmiah, mahasiswa belajar membangun dialog yang sehat, mengasah kepekaan sosial, dan menumbuhkan kepemimpinan yang berakar pada nilai keadilan.
                </p>
            </div>
        </div>
    </section>

    {{-- AJAKAN --}}
    <x-cta-band
        title="Jelajahi Kehidupan Akademik STH Lexora"
        description="Kenali lebih dekat visi, nilai-nilai dasar, dan komitmen STH Lexora dalam menyelenggarakan pendidikan hukum yang bermutu."
        primary-label="Kenali STH Lexora"
        :primary-href="route('profil')"
    />
</x-layout>
