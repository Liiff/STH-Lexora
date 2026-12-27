<?php

namespace Tests\Feature;

use App\Support\PublicShowcaseData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_static_public_pages_render_successfully(): void
    {
        $pages = [
            '/' => ['Membangun Integritas, Menegakkan Keadilan.', 'Berita Terkini', 'Pengumuman Akademik', 'Lembaga Bantuan Hukum STH Lexora', 'Artikel Hukum'],
            '/profil' => ['Profil STH Lexora', 'Nilai-Nilai Dasar Institusi', 'Visi', 'Misi'],
            '/berita' => ['Berita &amp; Pengumuman', 'Berita Utama', 'Daftar Berita Kampus', 'Pengumuman Resmi'],
            '/program-studi' => ['Program Studi', 'Ilmu Hukum', 'Magister Hukum', 'Mengapa Memilih STH Lexora?'],
            '/fasilitas' => ['Fasilitas Kampus', 'Perpustakaan Hukum', 'Moot Court', 'Ruang Tumbuh dan Berkarya'],
            '/layanan-bantuan-hukum' => ['Layanan Bantuan Hukum', 'Konsultasi Hukum Perdata', 'Konsultasi Hukum Pidana', 'Edukasi dan Penyuluhan Hukum', 'Pendampingan Hukum Masyarakat', 'Bagaimana Mengakses Layanan?'],
            '/artikel-hukum' => ['Artikel Hukum', 'Ruang Pengetahuan dan Pemikiran Hukum', 'Artikel Pilihan', 'Artikel Terbaru'],
        ];

        foreach ($pages as $uri => $snippets) {
            $response = $this->get($uri);

            $response->assertOk();
            foreach ($snippets as $snippet) {
                $response->assertSee($snippet, false);
            }
        }
    }

    public function test_every_news_and_announcement_detail_page_is_accessible(): void
    {
        foreach (PublicShowcaseData::news() as $news) {
            $this->get('/berita/' . $news['slug'])
                ->assertOk()
                ->assertSee($news['title'], false);
        }

        foreach (PublicShowcaseData::announcements() as $announcement) {
            $this->get('/berita/' . $announcement['slug'])
                ->assertOk()
                ->assertSee($announcement['title'], false);
        }
    }

    public function test_every_program_detail_page_is_accessible(): void
    {
        foreach (PublicShowcaseData::programs() as $program) {
            $this->get('/program-studi/' . $program['slug'])
                ->assertOk()
                ->assertSee($program['name'], false)
                ->assertSee($program['degree_full'], false);
        }
    }

    public function test_every_legal_service_detail_page_is_accessible(): void
    {
        foreach (PublicShowcaseData::services() as $service) {
            $this->get('/layanan-bantuan-hukum/' . $service['slug'])
                ->assertOk()
                ->assertSee($service['title'], false)
                ->assertSee($service['scope']['items'][0], false)
                ->assertSee($service['contact']['email'], false);
        }
    }

    public function test_every_article_detail_page_is_accessible(): void
    {
        foreach (PublicShowcaseData::articles() as $article) {
            $this->get('/artikel-hukum/' . $article['slug'])
                ->assertOk()
                ->assertSee($article['title'], false)
                ->assertSee($article['author'], false)
                ->assertSee($article['sections'][0]['heading'], false);
        }
    }

    public function test_unknown_slugs_return_not_found(): void
    {
        $this->get('/berita/slug-yang-tidak-ada')->assertNotFound();
        $this->get('/program-studi/slug-yang-tidak-ada')->assertNotFound();
        $this->get('/layanan-bantuan-hukum/slug-yang-tidak-ada')->assertNotFound();
        $this->get('/artikel-hukum/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_custom_not_found_page_is_rendered_when_debug_is_disabled(): void
    {
        config(['app.debug' => false]);

        $this->get('/berita/slug-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan', false)
            ->assertSee('Kembali ke Beranda', false);
    }

    public function test_layout_includes_navigation_styles_and_scripts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="konten-utama"', false)
            ->assertSee('id="kontak"', false)
            ->assertSee('x-data="{ open: false }"', false)
            ->assertSee('Playfair+Display', false)
            ->assertSee('Material+Symbols+Outlined', false);
    }
}
