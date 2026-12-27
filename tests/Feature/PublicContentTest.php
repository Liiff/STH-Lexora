<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_empty_states_without_any_content(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belum ada berita terbit')
            ->assertSee('Belum ada layanan aktif')
            ->assertSee('Belum ada artikel hukum terbit');
    }

    public function test_draft_and_inactive_content_are_hidden_from_public_pages(): void
    {
        $editor = User::factory()->editor()->create();

        $draftNews = News::query()->create([
            'user_id' => $editor->id,
            'title' => 'Berita Draf Tersembunyi',
            'body' => 'Isi berita draf.',
            'published_at' => null,
        ]);
        $publishedNews = News::query()->create([
            'user_id' => $editor->id,
            'title' => 'Berita Terbit Publik',
            'body' => 'Isi berita terbit.',
            'published_at' => now(),
        ]);

        $draftAnnouncement = Announcement::query()->create([
            'title' => 'Pengumuman Draf Tersembunyi',
            'body' => 'Isi pengumuman draf.',
            'published_at' => null,
        ]);
        $publishedAnnouncement = Announcement::query()->create([
            'title' => 'Pengumuman Terbit Publik',
            'body' => 'Isi pengumuman terbit.',
            'published_at' => now(),
        ]);

        $inactiveService = LegalService::query()->create([
            'name' => 'Layanan Nonaktif Tersembunyi',
            'description' => 'Isi layanan nonaktif.',
            'is_active' => false,
        ]);
        $activeService = LegalService::query()->create([
            'name' => 'Layanan Aktif Publik',
            'description' => 'Isi layanan aktif.',
            'is_active' => true,
        ]);

        $draftArticle = LegalArticle::query()->create([
            'user_id' => $editor->id,
            'title' => 'Artikel Draf Tersembunyi',
            'category' => 'Hukum Adat',
            'body' => 'Isi artikel draf.',
            'published_at' => null,
        ]);
        $publishedArticle = LegalArticle::query()->create([
            'user_id' => $editor->id,
            'title' => 'Artikel Terbit Publik',
            'category' => 'Hukum Pidana',
            'body' => 'Isi artikel terbit.',
            'published_at' => now(),
        ]);

        // Daftar publik: hanya konten terbit/aktif.
        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Terbit Publik')
            ->assertDontSee('Berita Draf Tersembunyi')
            ->assertSee('Pengumuman Terbit Publik')
            ->assertDontSee('Pengumuman Draf Tersembunyi');

        $this->get(route('layanan-bantuan-hukum.index'))
            ->assertOk()
            ->assertSee('Layanan Aktif Publik')
            ->assertDontSee('Layanan Nonaktif Tersembunyi');

        $this->get(route('artikel-hukum.index'))
            ->assertOk()
            ->assertSee('Artikel Terbit Publik')
            ->assertDontSee('Artikel Draf Tersembunyi')
            ->assertSee('Hukum Pidana')
            ->assertDontSee('Hukum Adat');

        // Detail konten terbit/aktif dapat dibuka, draf/nonaktif mengembalikan 404.
        $this->get(route('berita.show', $publishedNews->slug))->assertOk()->assertSee('Berita Terbit Publik');
        $this->get(route('berita.show', $draftNews->slug))->assertNotFound();
        $this->get(route('berita.show', $publishedAnnouncement->slug))->assertOk()->assertSee('Pengumuman Terbit Publik');
        $this->get(route('berita.show', $draftAnnouncement->slug))->assertNotFound();
        $this->get(route('layanan-bantuan-hukum.show', $activeService->slug))->assertOk()->assertSee('Layanan Aktif Publik');
        $this->get(route('layanan-bantuan-hukum.show', $inactiveService->slug))->assertNotFound();
        $this->get(route('artikel-hukum.show', $publishedArticle->slug))->assertOk()->assertSee('Artikel Terbit Publik');
        $this->get(route('artikel-hukum.show', $draftArticle->slug))->assertNotFound();
    }

    public function test_home_falls_back_to_latest_published_news_when_none_is_marked_featured(): void
    {
        $editor = User::factory()->editor()->create();

        News::query()->create([
            'user_id' => $editor->id,
            'title' => 'Berita Tanpa Penanda Utama',
            'body' => 'Isi berita.',
            'is_featured' => false,
            'published_at' => now(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berita Tanpa Penanda Utama')
            ->assertDontSee('Belum ada berita terbit');

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Tanpa Penanda Utama')
            ->assertDontSee('Belum ada berita terbit');
    }

    public function test_home_page_shows_up_to_three_active_legal_services_from_database(): void
    {
        foreach (range(1, 4) as $number) {
            LegalService::query()->create([
                'name' => "Layanan Aktif {$number}",
                'short_description' => "Ringkasan layanan aktif {$number}.",
                'description' => "Deskripsi layanan aktif {$number}.",
                'is_active' => true,
            ]);
        }

        LegalService::query()->create([
            'name' => 'Layanan Nonaktif',
            'description' => 'Tidak boleh tampil di beranda.',
            'is_active' => false,
        ]);

        $response = $this->get(route('home'))->assertOk();

        $response->assertSee('Layanan Aktif 1');
        $response->assertSee('Layanan Aktif 2');
        $response->assertSee('Layanan Aktif 3');
        $response->assertDontSee('Layanan Aktif 4');
        $response->assertDontSee('Layanan Nonaktif');
        $response->assertDontSee('Konsultasi Hukum Gratis');

        $this->get(route('layanan-bantuan-hukum.index'))
            ->assertOk()
            ->assertSee('Layanan Aktif 1')
            ->assertSee('Layanan Aktif 4')
            ->assertDontSee('Layanan Nonaktif');
    }

    public function test_program_and_facility_pages_read_from_database(): void
    {
        StudyProgram::query()->create([
            'name' => 'Program Magister Kenotariatan',
            'degree' => 'Magister (M.Kn.)',
            'description' => 'Program studi kenotariatan dari database.',
        ]);

        Facility::query()->create([
            'name' => 'Ruang Sidang Tiruan',
            'category' => 'Sarana Praktik Hukum',
            'description' => 'Ruang sidang tiruan dari database.',
            'is_prominent' => true,
        ]);

        $this->get(route('program-studi.index'))
            ->assertOk()
            ->assertSee('Program Magister Kenotariatan')
            ->assertDontSee('Ilmu Hukum');

        $this->get(route('program-studi.show', 'program-magister-kenotariatan'))
            ->assertOk()
            ->assertSee('Program Magister Kenotariatan')
            ->assertSee('Program studi kenotariatan dari database.');

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Ruang Sidang Tiruan')
            ->assertDontSee('Perpustakaan Hukum');
    }

    public function test_public_news_detail_only_uses_published_content_for_related_lists(): void
    {
        $editor = User::factory()->editor()->create();

        $published = News::query()->create([
            'user_id' => $editor->id,
            'title' => 'Berita Utama Terbit',
            'body' => 'Isi berita utama.',
            'published_at' => now(),
        ]);

        News::query()->create([
            'user_id' => $editor->id,
            'title' => 'Berita Draf Terkait',
            'body' => 'Isi berita draf.',
            'published_at' => null,
        ]);

        $this->get(route('berita.show', $published->slug))
            ->assertOk()
            ->assertSee('Berita Utama Terbit')
            ->assertDontSee('Berita Draf Terkait');
    }
}
