<?php

namespace App\Support\Showcase;

/**
 * Konten dummy fasilitas kampus (tahap frontend).
 */
class FacilityContent
{
    public static function heroImage(): array
    {
        return [
            'src' => 'images/kampus-utama.png',
            'alt' => 'Gedung utama dan lingkungan kampus Sekolah Tinggi Hukum Lexora',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function intro(): array
    {
        return [
            'Kualitas pendidikan tinggi hukum sangat dipengaruhi oleh ketersediaan sarana belajar yang kondusif, tertata, dan relevan dengan kebutuhan keilmuan masa kini. STH Lexora merancang setiap ruang di lingkungan kampus untuk menumbuhkan tradisi membaca, berdiskusi, dan berlatih praktik hukum secara profesional.',
            'Dari perpustakaan hukum yang tenang hingga ruang peradilan semu yang representatif, seluruh fasilitas dikelola agar mahasiswa dan dosen dapat menjalankan kegiatan akademik, penelitian, serta pengabdian masyarakat secara optimal.',
        ];
    }

    /**
     * Fasilitas utama (ditampilkan menonjol) dan fasilitas pendukung.
     *
     * @return array<int, array{category: string, name: string, description: string, image: string, image_alt: string, prominent: bool}>
     */
    public static function facilities(): array
    {
        return [
            [
                'category' => 'Pusat Riset Hukum',
                'name' => 'Perpustakaan Hukum',
                'description' => 'Koleksi literatur hukum, jurnal ilmiah, buku referensi, dan ruang baca yang nyaman untuk mendukung penelitian mahasiswa.',
                'image' => 'images/perpustakaan-hukum.png',
                'image_alt' => 'Perpustakaan Hukum STH Lexora dengan koleksi literatur dan ruang baca',
                'prominent' => true,
            ],
            [
                'category' => 'Praktik Persidangan',
                'name' => 'Moot Court (Ruang Peradilan Semu)',
                'description' => 'Ruang simulasi persidangan untuk melatih kemampuan praktik dan argumentasi hukum mahasiswa.',
                'image' => 'images/moot-court.png',
                'image_alt' => 'Ruang Peradilan Semu (Moot Court) STH Lexora',
                'prominent' => true,
            ],
            [
                'category' => 'Ruang Perkuliahan',
                'name' => 'Ruang Perkuliahan',
                'description' => 'Ruang belajar yang nyaman dan mendukung kegiatan perkuliahan interaktif.',
                'image' => 'images/ruang-kuliah.png',
                'image_alt' => 'Ruang Perkuliahan STH Lexora',
                'prominent' => false,
            ],
            [
                'category' => 'Laboratorium Komputer',
                'name' => 'Laboratorium Komputer',
                'description' => 'Fasilitas komputer untuk mendukung pembelajaran teknologi, penelitian, dan kebutuhan akademik.',
                'image' => 'images/lab-komputer.png',
                'image_alt' => 'Laboratorium Komputer STH Lexora',
                'prominent' => false,
            ],
            [
                'category' => 'Auditorium',
                'name' => 'Auditorium',
                'description' => 'Ruang untuk seminar nasional, kuliah umum, diskusi ilmiah, dan kegiatan akademik lainnya.',
                'image' => 'images/kuliah-umum.png',
                'image_alt' => 'Auditorium STH Lexora untuk seminar nasional dan kuliah umum',
                'prominent' => false,
            ],
            [
                'category' => 'Ruang Diskusi Mahasiswa',
                'name' => 'Ruang Diskusi Mahasiswa',
                'description' => 'Area kolaboratif untuk diskusi kelompok, organisasi, dan pengembangan gagasan mahasiswa.',
                'image' => 'images/ruang-diskusi.png',
                'image_alt' => 'Ruang Diskusi Mahasiswa STH Lexora',
                'prominent' => false,
            ],
        ];
    }

    public static function cultureImage(): array
    {
        return [
            'src' => 'images/halaman-kampus.png',
            'alt' => 'Suasana halaman kampus dan kolaborasi mahasiswa STH Lexora',
        ];
    }
}
