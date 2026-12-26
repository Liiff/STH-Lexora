<?php

namespace App\Support\Showcase;

/**
 * Konten dummy layanan bantuan hukum (tahap frontend).
 */
class LegalServiceContent
{
    public static function heroImage(): array
    {
        return [
            'src' => 'images/penyuluhan-hukum.png',
            'alt' => 'Kegiatan konsultasi hukum publik di Klinik Bantuan Hukum STH Lexora',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function intro(): array
    {
        return [
            'Sebagai institusi pendidikan tinggi hukum, STH Lexora memandang pengabdian kepada masyarakat sebagai bagian tak terpisahkan dari Tri Dharma Perguruan Tinggi. Melalui unit layanan bantuan hukum kampus, kami berupaya menjembatani kesenjangan akses terhadap informasi dan pemahaman hukum di tengah masyarakat.',
            'Program ini dijalankan oleh tim dosen pembimbing dan mahasiswa tingkat akhir yang terlatih, dengan menekankan pendekatan edukatif, empatik, serta pemberdayaan hukum agar warga memahami hak dan kewajiban hukumnya secara bermartabat.',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        return [
            [
                'slug' => 'konsultasi-hukum-perdata',
                'icon' => 'handshake',
                'title' => 'Konsultasi Hukum Perdata',
                'short_description' => 'Layanan informasi dan konsultasi awal terkait permasalahan hukum perdata, seperti perjanjian, keluarga, dan sengketa antarindividu.',
                'hero_description' => 'Layanan informasi dan konsultasi awal terkait permasalahan hukum perdata, seperti perjanjian, keluarga, dan sengketa antarindividu, yang diberikan secara cuma-cuma oleh tim dosen pembimbing bersama mahasiswa klinik hukum.',
                'image' => 'images/mediasi-perdata.png',
                'image_alt' => 'Kegiatan konsultasi hukum perdata bersama dosen pembimbing dan mahasiswa STH Lexora',
                'description' => [
                    'Layanan Konsultasi Hukum Perdata STH Lexora ditujukan bagi masyarakat umum yang membutuhkan pemahaman awal mengenai persoalan hukum keperdataan. Konsultasi bersifat edukatif: warga memperoleh penjelasan mengenai hak, kewajiban, dasar hukum yang relevan, serta langkah yang dapat ditempuh untuk menyelesaikan persoalan tersebut.',
                    'Tim layanan terdiri atas dosen pembimbing bidang hukum perdata dan mahasiswa tingkat akhir yang telah lulus mata kuliah klinik hukum. Seluruh proses konsultasi berlangsung secara rahasia dan menghormati martabat setiap pihak yang berhadapan dengan persoalan hukum.',
                ],
                'scope' => [
                    'title' => 'Ruang Lingkup Layanan',
                    'intro' => 'Persoalan perdata yang dapat dikonsultasikan pada layanan ini antara lain:',
                    'items' => [
                        'Perjanjian, utang-piutang, dan wanprestasi antarpribadi maupun dengan badan usaha.',
                        'Sengketa waris, hibah, dan pembagian harta keluarga.',
                        'Persoalan hukum keluarga seperti perceraian, hak asuh anak, dan nafkah.',
                        'Sengketa batas tanah dan kepemilikan properti sederhana.',
                        'Ganti rugi akibat perbuatan melawan hukum antarindividu.',
                    ],
                ],
                'requirements' => [
                    'title' => 'Persyaratan',
                    'intro' => 'Pemohon konsultasi perlu menyiapkan dokumen berikut agar proses konsultasi berjalan efektif:',
                    'items' => [
                        'Salinan kartu identitas (KTP/KK) pemohon yang masih berlaku.',
                        'Kronologi singkat persoalan yang ditulis secara jelas dan runtut.',
                        'Salinan dokumen pendukung, seperti perjanjian, surat kuasa, akta, atau surat menyurat terkait.',
                        'Surat kuasa apabila pemohon mewakili pihak lain.',
                    ],
                ],
                'schedule' => [
                    'title' => 'Jadwal Layanan',
                    'items' => [
                        ['label' => 'Hari layanan', 'value' => 'Senin – Kamis'],
                        ['label' => 'Jam layanan', 'value' => '09.00 – 14.00 WIB'],
                        ['label' => 'Format', 'value' => 'Tatap muka (dengan pendaftaran) atau daring'],
                        ['label' => 'Lokasi', 'value' => 'Klinik Bantuan Hukum, Gedung B Lantai 1, Kampus Dharmawangsa'],
                    ],
                    'note' => 'Pendaftaran disarankan dilakukan paling lambat tiga hari kerja sebelum jadwal konsultasi yang dipilih.',
                ],
                'contact' => [
                    'title' => 'Kontak Layanan',
                    'person' => 'Koordinator Konsultasi Hukum Perdata',
                    'phone' => '(021) 720-4810',
                    'phone_href' => 'tel:+62217204810',
                    'email' => 'bantuanhukum@sthlexora.ac.id',
                    'email_href' => 'mailto:bantuanhukum@sthlexora.ac.id?subject=Konsultasi%20Hukum%20Perdata',
                ],
                'notes' => [
                    'Konsultasi tidak mencakup kewenangan advokat untuk mewakili pemohon di pengadilan.',
                    'Layanan ini memberikan informasi dan pemahaman awal, bukan jaminan hasil atas suatu perkara.',
                ],
            ],
            [
                'slug' => 'konsultasi-hukum-pidana',
                'icon' => 'gavel',
                'title' => 'Konsultasi Hukum Pidana',
                'short_description' => 'Layanan informasi hukum awal terkait permasalahan pidana dan pemahaman mengenai prosedur hukum yang berlaku.',
                'hero_description' => 'Layanan informasi hukum awal terkait permasalahan pidana dan pemahaman mengenai prosedur hukum yang berlaku, termasuk hak-hak pelapor, korban, maupun pihak yang dilaporkan.',
                'image' => 'images/moot-court.png',
                'image_alt' => 'Pemahaman prosedur hukum pidana bersama tim bantuan hukum STH Lexora',
                'description' => [
                    'Layanan Konsultasi Hukum Pidana STH Lexora memberikan penjelasan awal mengenai prosedur hukum pidana kepada masyarakat. Tim layanan membantu pemohon memahami kedudukan, hak, dan kewajiban masing-masing pihak dalam suatu perkara pidana, mulai dari tahap pelaporan hingga proses peradilan.',
                    'Karena menyangkut urusan yang bersifat sensitif, konsultasi pidana berlangsung dalam suasana yang menjaga kerahasiaan informasi. Pemohon yang membutuhkan pendampingan lebih lanjut akan diarahkan pada skema pendampingan hukum masyarakat atau rujukan ke lembaga bantuan hukum mitra.',
                ],
                'scope' => [
                    'title' => 'Ruang Lingkup Layanan',
                    'intro' => 'Persoalan pidana yang dapat dikonsultasikan pada layanan ini antara lain:',
                    'items' => [
                        'Pemahaman prosedur pelaporan, penyelidikan, dan penyidikan tindak pidana.',
                        'Penjelasan hak-hak korban dan pelapor dalam proses hukum pidana.',
                        'Penjelasan hak tersangka atau terdakwa, termasuk hak didampingi penasihat hukum.',
                        'Informasi mengenai mekanisme pengaduan atas dugaan pelanggaran hukum oleh aparat.',
                        'Pemahaman awal mengenai tindak pidana penipuan dalam transaksi daring.',
                    ],
                ],
                'requirements' => [
                    'title' => 'Persyaratan',
                    'intro' => 'Pemohon konsultasi perlu menyiapkan dokumen berikut:',
                    'items' => [
                        'Salinan kartu identitas (KTP/KK) pemohon yang masih berlaku.',
                        'Kronologi kejadian secara singkat dan berurutan.',
                        'Salinan dokumen pendukung seperti laporan polisi, surat panggilan, atau bukti transaksi.',
                        'Surat kuasa apabila pemohon mendampingi anggota keluarga.',
                    ],
                ],
                'schedule' => [
                    'title' => 'Jadwal Layanan',
                    'items' => [
                        ['label' => 'Hari layanan', 'value' => 'Selasa & Kamis'],
                        ['label' => 'Jam layanan', 'value' => '09.00 – 13.00 WIB'],
                        ['label' => 'Format', 'value' => 'Tatap muka dengan janji temu'],
                        ['label' => 'Lokasi', 'value' => 'Klinik Bantuan Hukum, Gedung B Lantai 1, Kampus Dharmawangsa'],
                    ],
                    'note' => 'Dalam kondisi mendesak, pemohon dapat menghubungi kontak layanan terlebih dahulu untuk penjadwalan prioritas.',
                ],
                'contact' => [
                    'title' => 'Kontak Layanan',
                    'person' => 'Koordinator Konsultasi Hukum Pidana',
                    'phone' => '(021) 720-4810',
                    'phone_href' => 'tel:+62217204810',
                    'email' => 'bantuanhukum@sthlexora.ac.id',
                    'email_href' => 'mailto:bantuanhukum@sthlexora.ac.id?subject=Konsultasi%20Hukum%20Pidana',
                ],
                'notes' => [
                    'Konsultasi tidak mencakup kewenangan advokat untuk mewakili pemohon di pengadilan.',
                    'Dalam hal terdapat dugaan tindak pidana yang sedang berjalan, pemohon disarankan segera melapor kepada aparat penegak hukum setempat.',
                ],
            ],
            [
                'slug' => 'edukasi-penyuluhan-hukum',
                'icon' => 'menu_book',
                'title' => 'Edukasi dan Penyuluhan Hukum',
                'short_description' => 'Kegiatan edukasi untuk meningkatkan pemahaman masyarakat mengenai hak, kewajiban, dan peraturan hukum.',
                'hero_description' => 'Kegiatan edukasi untuk meningkatkan pemahaman masyarakat mengenai hak, kewajiban, dan peraturan hukum yang dilaksanakan bersama kelurahan, sekolah, maupun organisasi masyarakat.',
                'image' => 'images/penyuluhan-hukum.png',
                'image_alt' => 'Penyuluhan hukum masyarakat oleh tim LBH STH Lexora',
                'description' => [
                    'Program Edukasi dan Penyuluhan Hukum STH Lexora dirancang untuk memperluas literasi hukum masyarakat. Materi disusun secara sederhana dan kontekstual agar mudah dipahami, dengan pendekatan dialogis yang memberi ruang bagi warga untuk bertanya dan berbagi pengalaman.',
                    'Kegiatan dapat diselenggarakan di lingkungan kelurahan, sekolah, tempat ibadah, maupun ruang publik lainnya. Tema penyuluhan dapat disesuaikan dengan kebutuhan masyarakat, seperti perlindungan konsumen, hak pekerja, perlindungan anak, administrasi kependudukan, dan pencegahan pinjaman ilegal.',
                ],
                'scope' => [
                    'title' => 'Ruang Lingkup Kegiatan',
                    'intro' => 'Bentuk kegiatan edukasi hukum yang tersedia antara lain:',
                    'items' => [
                        'Penyuluhan hukum tematik bagi warga kelurahan dan komunitas.',
                        'Sosialisasi kesadaran hukum bagi pelajar dan mahasiswa.',
                        'Pelatihan paralegal sederhana bagi pengurus organisasi masyarakat.',
                        'Diskusi hukum interaktif dan klinik literasi hukum digital.',
                        'Penyusunan materi edukasi hukum yang mudah diakses publik.',
                    ],
                ],
                'requirements' => [
                    'title' => 'Persyaratan',
                    'intro' => 'Bagi lembaga atau kelompok masyarakat yang ingin mengajukan kegiatan penyuluhan:',
                    'items' => [
                        'Surat permohonan resmi dari lembaga, kelurahan, atau organisasi pemohon.',
                        'Keterangan mengenai sasaran peserta dan perkiraan jumlah peserta.',
                        'Usulan tema atau permasalahan hukum yang ingin dibahas.',
                        'Informasi usulan waktu dan tempat pelaksanaan kegiatan.',
                    ],
                ],
                'schedule' => [
                    'title' => 'Jadwal Layanan',
                    'items' => [
                        ['label' => 'Hari layanan', 'value' => 'Selasa – Jumat'],
                        ['label' => 'Jam layanan', 'value' => '09.00 – 15.00 WIB (sesuai kesepakatan)'],
                        ['label' => 'Format', 'value' => 'Tatap muka di lokasi pemohon atau di kampus'],
                        ['label' => 'Pengajuan', 'value' => 'Paling lambat 14 hari kerja sebelum pelaksanaan'],
                    ],
                    'note' => 'Ketersediaan tim penyuluh dan jadwal kegiatan dikonfirmasi setelah permohonan ditinjau oleh koordinator layanan.',
                ],
                'contact' => [
                    'title' => 'Kontak Layanan',
                    'person' => 'Koordinator Edukasi & Penyuluhan Hukum',
                    'phone' => '(021) 720-4810',
                    'phone_href' => 'tel:+62217204810',
                    'email' => 'bantuanhukum@sthlexora.ac.id',
                    'email_href' => 'mailto:bantuanhukum@sthlexora.ac.id?subject=Pengajuan%20Edukasi%20dan%20Penyuluhan%20Hukum',
                ],
                'notes' => [
                    'Kegiatan penyuluhan bersifat edukatif dan tidak dimaksudkan untuk memberikan pendapat hukum atas perkara konkret.',
                    'Permohonan dari lembaga pendidikan negeri dan kelompok masyarakat berpenghasilan rendah diprioritaskan.',
                ],
            ],
            [
                'slug' => 'pendampingan-hukum-masyarakat',
                'icon' => 'support_agent',
                'title' => 'Pendampingan Hukum Masyarakat',
                'short_description' => 'Informasi mengenai layanan pendampingan hukum bagi masyarakat sesuai kapasitas, ketentuan, dan ketersediaan layanan institusi.',
                'hero_description' => 'Informasi mengenai layanan pendampingan hukum bagi masyarakat sesuai kapasitas, ketentuan, dan ketersediaan layanan institusi, dengan prioritas bagi kelompok rentan dan masyarakat tidak mampu.',
                'image' => 'images/diskusi-senat.png',
                'image_alt' => 'Tim pendampingan hukum STH Lexora berdiskusi menelaah berkas perkara',
                'description' => [
                    'Layanan Pendampingan Hukum Masyarakat STH Lexora merupakan kelanjutan dari program konsultasi dan penyuluhan hukum. Pendampingan diberikan secara terbatas kepada masyarakat yang memenuhi kriteria, melalui pemeriksaan awal berkas, penyusunan kronologi, serta pendampingan dalam proses mediasi atau prosedur administrasi.',
                    'Setiap permohonan pendampingan ditinjau oleh tim penilai yang terdiri atas dosen pembimbing dan koordinator klinik hukum. Kriteria penilaian meliputi urgensi persoalan, kelengkapan bukti, serta ketersediaan kapasitas tim. Pemohon yang tidak dapat dipenuhi akan memperoleh rujukan kepada lembaga bantuan hukum mitra.',
                ],
                'scope' => [
                    'title' => 'Ruang Lingkup Layanan',
                    'intro' => 'Bentuk pendampingan yang dapat diberikan sesuai hasil penilaian berkas:',
                    'items' => [
                        'Pendampingan penyelesaian sengketa di luar pengadilan melalui mediasi.',
                        'Pendampingan dalam pengajuan atau korespondensi administratif terkait persoalan hukum.',
                        'Bantuan penyusunan kronologi, permohonan, atau surat kuasa sederhana.',
                        'Pendampingan bagi kelompok rentan dalam pengajuan perlindungan hukum.',
                        'Rujukan kepada lembaga bantuan hukum mitra untuk perkara yang memerlukan litigasi.',
                    ],
                ],
                'requirements' => [
                    'title' => 'Persyaratan',
                    'intro' => 'Pengajuan pendampingan hukum memerlukan dokumen berikut:',
                    'items' => [
                        'Surat permohonan pendampingan yang ditujukan kepada Koordinator LBH STH Lexora.',
                        'Salinan kartu identitas pemohon dan surat keterangan domisili.',
                        'Keterangan bahwa pemohon termasuk kelompok rentan atau masyarakat berpenghasilan rendah.',
                        'Kronologi persoalan beserta seluruh dokumen bukti pendukung.',
                        'Surat pernyataan yang ditandatangani pemohon mengenai kebenaran informasi yang disampaikan.',
                    ],
                ],
                'schedule' => [
                    'title' => 'Jadwal Layanan',
                    'items' => [
                        ['label' => 'Hari layanan', 'value' => 'Senin – Jumat'],
                        ['label' => 'Jam layanan', 'value' => '09.00 – 15.00 WIB'],
                        ['label' => 'Format', 'value' => 'Tatap muka dengan janji temu dan penelaahan berkas'],
                        ['label' => 'Lokasi', 'value' => 'Klinik Bantuan Hukum, Gedung B Lantai 1, Kampus Dharmawangsa'],
                    ],
                    'note' => 'Setiap permohonan memerlukan waktu penelaahan 5–7 hari kerja sebelum keputusan pendampingan disampaikan kepada pemohon.',
                ],
                'contact' => [
                    'title' => 'Kontak Layanan',
                    'person' => 'Koordinator Pendampingan Hukum Masyarakat',
                    'phone' => '(021) 720-4810',
                    'phone_href' => 'tel:+62217204810',
                    'email' => 'bantuanhukum@sthlexora.ac.id',
                    'email_href' => 'mailto:bantuanhukum@sthlexora.ac.id?subject=Pengajuan%20Pendampingan%20Hukum%20Masyarakat',
                ],
                'notes' => [
                    'Pendampingan bersifat pro bono dan tidak dipungut biaya.',
                    'Keputusan penerimaan pendampingan merupakan kewenangan tim penilai dan tidak dapat diganggu gugat.',
                    'Perkara yang memerlukan kuasa advokat di pengadilan akan dirujuk kepada lembaga bantuan hukum mitra.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array{slug: string, icon: string, title: string, short_description: string}>
     */
    public static function indexCards(): array
    {
        return array_map(fn (array $service): array => [
            'slug' => $service['slug'],
            'icon' => $service['icon'],
            'title' => $service['title'],
            'short_description' => $service['short_description'],
        ], self::services());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    /**
     * Layanan lain untuk bagian "Layanan Lainnya" di halaman detail.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function others(string $slug): array
    {
        return array_values(array_filter(
            self::indexCards(),
            fn (array $service): bool => $service['slug'] !== $slug
        ));
    }
}
