<?php

namespace App\Support\Showcase;

/**
 * Konten institusional statis (dummy) untuk tahap frontend.
 * Akan diganti dengan data dari tabel settings pada tahap backend.
 */
class SiteContent
{
    public static function site(): array
    {
        return [
            'name' => 'STH Lexora',
            'full_name' => 'Sekolah Tinggi Hukum Lexora',
            'short_name' => 'STH Lexora',
            'tagline' => 'Sekolah Tinggi Hukum',
            'description' => 'Lembaga pendidikan tinggi ilmu hukum terakreditasi unggul yang berdedikasi pada pembentukan sarjana hukum berintegritas dan berwawasan global.',
            'address' => 'Jl. Dharmawangsa Raya No. 48, Kebayoran Baru, Jakarta Selatan 12160',
            'phone' => '(021) 720-4810',
            'phone_href' => 'tel:+62217204810',
            'email' => 'humas@sthlexora.ac.id',
            'email_href' => 'mailto:humas@sthlexora.ac.id',
            'legal_email' => 'bantuanhukum@sthlexora.ac.id',
            'legal_email_href' => 'mailto:bantuanhukum@sthlexora.ac.id',
            'socials' => [
                ['label' => 'Instagram', 'url' => 'https://www.instagram.com/'],
                ['label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/'],
                ['label' => 'YouTube', 'url' => 'https://www.youtube.com/'],
            ],
        ];
    }

    /**
     * @return array<int, array{key: string, label: string, route: string, fragment?: string}>
     */
    public static function navigation(): array
    {
        return [
            ['key' => 'beranda', 'label' => 'Beranda', 'route' => 'home'],
            ['key' => 'profil', 'label' => 'Profil', 'route' => 'profil'],
            ['key' => 'program-studi', 'label' => 'Program Studi', 'route' => 'program-studi.index'],
            ['key' => 'fasilitas', 'label' => 'Fasilitas', 'route' => 'fasilitas'],
            ['key' => 'berita', 'label' => 'Berita', 'route' => 'berita.index'],
            ['key' => 'pengumuman', 'label' => 'Pengumuman', 'route' => 'berita.index', 'fragment' => 'pengumuman'],
            ['key' => 'bantuan-hukum', 'label' => 'Bantuan Hukum', 'route' => 'layanan-bantuan-hukum.index'],
            ['key' => 'artikel-hukum', 'label' => 'Artikel Hukum', 'route' => 'artikel-hukum.index'],
        ];
    }

    public static function welcome(): array
    {
        return [
            'eyebrow' => 'Sambutan Pimpinan',
            'title' => 'Menempa Pemikir Hukum yang Berani dan Beretika',
            'quote' => 'Pendidikan hukum tidak sekadar mengajarkan hafalan pasal, melainkan menanamkan nalar kritis, kepekaan nurani, dan keberanian moral untuk menjaga marwah hukum di tengah perubahan zaman.',
            'paragraph' => 'Di STH Lexora, setiap mahasiswa dibimbing melalui metode pembelajaran kasus komparatif, peradilan semu berstandar internasional, serta keterlibatan langsung di klinik bantuan hukum masyarakat.',
            'name' => 'Prof. Dr. Haryanto, S.H., LL.M.',
            'role' => 'Ketua Sekolah Tinggi Hukum Lexora',
            'image' => 'images/ketua-sth.png',
            'image_alt' => 'Prof. Dr. Haryanto, S.H., LL.M., Ketua STH Lexora',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function about(): array
    {
        return [
            'Sekolah Tinggi Hukum Lexora (STH Lexora) didirikan sebagai pusat unggulan pendidikan tinggi hukum di Indonesia yang berfokus pada pengembangan ilmu hukum, etika profesi, dan penguatan kesadaran konstitusional. Sejak berdiri, institusi ini menempatkan kejujuran intelektual dan kepedulian sosial sebagai fondasi utama dalam setiap proses pembelajaran.',
            'Melalui perpaduan kurikulum doktrinal yang kokoh, kajian hukum interdisipliner, serta praktik peradilan semu dan klinik hukum, STH Lexora membina sivitas akademika agar mampu menjawab tantangan penegakan hukum kontemporer dengan ketajaman analisis dan integritas moral yang tinggi.',
        ];
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public static function stats(): array
    {
        return [
            ['value' => '1998', 'label' => 'Tahun Pendirian'],
            ['value' => '45+', 'label' => 'Dosen & Peneliti Tetap'],
            ['value' => '3.200+', 'label' => 'Alumni Sarjana Hukum'],
        ];
    }

    /**
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    public static function values(): array
    {
        return [
            [
                'icon' => 'verified_user',
                'title' => 'Integritas',
                'description' => 'Menjunjung tinggi kejujuran ilmiah, keteguhan prinsip moral, dan akuntabilitas dalam setiap langkah akademik maupun pengabdian hukum.',
            ],
            [
                'icon' => 'balance',
                'title' => 'Keadilan',
                'description' => 'Menempatkan perlindungan hak asasi manusia, kesetaraan di hadapan hukum, dan keberpihakan pada kebenaran substantif sebagai tujuan utama ilmu hukum.',
            ],
            [
                'icon' => 'school',
                'title' => 'Keunggulan Akademik',
                'description' => 'Mendorong standar riset hukum yang ketat, pemikiran kritis, dan penguasaan wawasan hukum nasional maupun internasional secara berkelanjutan.',
            ],
        ];
    }

    public static function vision(): string
    {
        return 'Menjadi institusi pendidikan tinggi hukum yang unggul, berintegritas, dan berkontribusi dalam mewujudkan keadilan serta supremasi hukum.';
    }

    /**
     * @return array<int, array{number: string, title: string, description: string}>
     */
    public static function missions(): array
    {
        return [
            [
                'number' => '01',
                'title' => 'Pendidikan Hukum Berkualitas',
                'description' => 'Menyelenggarakan pendidikan hukum yang berkualitas dan berorientasi pada pembentukan karakter, integritas, serta kepekaan sosial.',
            ],
            [
                'number' => '02',
                'title' => 'Riset & Kajian Ilmiah Hukum',
                'description' => 'Mengembangkan penelitian hukum yang inovatif dan relevan guna menjawab dinamika ketatanegaraan, sosial, dan perkembangan masyarakat.',
            ],
            [
                'number' => '03',
                'title' => 'Pengabdian & Bantuan Hukum',
                'description' => 'Melaksanakan pengabdian kepada masyarakat melalui layanan bantuan hukum yang profesional, inklusif, dan berkeadilan.',
            ],
            [
                'number' => '04',
                'title' => 'Tata Kelola Akademik Unggul',
                'description' => 'Membangun tata kelola institusi akademik yang transparan, kolaboratif, dan berstandar mutu pendidikan tinggi hukum.',
            ],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function commitment(): array
    {
        return [
            'STH Lexora meyakini bahwa penguasaan teks perundang-undangan harus berjalan seiring dengan kepekaan nurani. Setiap lulusan dipersiapkan tidak hanya untuk menjadi praktisi hukum yang cakap di ruang sidang dan lembaga negara, tetapi juga warga negara yang bertanggung jawab terhadap keadilan sosial.',
            'Dengan dukungan dosen berkualifikasi doktoral, perpustakaan hukum yang lengkap, serta jejaring kemitraan dengan lembaga peradilan dan organisasi masyarakat sipil, kami memastikan mahasiswa memperoleh pengalaman belajar yang utuh dan bermakna.',
        ];
    }

    /**
     * Alasan memilih STH Lexora pada halaman Program Studi.
     *
     * @return array<int, array{icon: string, title: string, description: string}>
     */
    public static function reasons(): array
    {
        return [
            [
                'icon' => 'menu_book',
                'title' => 'Pembelajaran Berbasis Studi Kasus Hukum',
                'description' => 'Mahasiswa dilatih menelaah putusan pengadilan, sengketa aktual, dan perancangan naskah hukum melalui metode studi kasus terstruktur.',
            ],
            [
                'icon' => 'verified_user',
                'title' => 'Penguatan Etika dan Integritas Profesional',
                'description' => 'Setiap jenjang pendidikan menanamkan standar etika profesi, kejujuran intelektual, serta tanggung jawab sosial terhadap keadilan.',
            ],
            [
                'icon' => 'gavel',
                'title' => 'Pengembangan Kemampuan Analisis dan Argumentasi Hukum',
                'description' => 'Forum diskusi ilmiah, klinik hukum, dan simulasi persidangan mengasah logika yuridis dan keterampilan berargumentasi secara sistematis.',
            ],
        ];
    }

    /**
     * Alur mengakses layanan bantuan hukum.
     *
     * @return array<int, array{number: string, title: string, description: string}>
     */
    public static function accessSteps(): array
    {
        return [
            ['number' => '01', 'title' => 'Pilih Layanan', 'description' => 'Kenali jenis layanan yang sesuai dengan kebutuhan.'],
            ['number' => '02', 'title' => 'Pelajari Persyaratan', 'description' => 'Periksa persyaratan dan informasi layanan.'],
            ['number' => '03', 'title' => 'Hubungi Kami', 'description' => 'Gunakan kontak resmi untuk memperoleh informasi lebih lanjut.'],
        ];
    }

    public static function legalDisclaimer(): string
    {
        return 'Layanan diberikan berdasarkan ruang lingkup, kapasitas, dan ketentuan yang berlaku di STH Lexora. Informasi pada halaman ini bukan pengganti konsultasi hukum profesional.';
    }

    public static function articleDisclaimer(): string
    {
        return 'Artikel pada halaman ini ditujukan untuk tujuan edukasi dan pengembangan wawasan hukum, bukan sebagai pengganti konsultasi hukum profesional.';
    }
}
