<?php

namespace Tests\Feature\Admin;

use App\Models\Announcement;
use App\Models\LegalArticle;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_create_publish_update_and_delete_news(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Seminar Nasional Hukum Tata Negara 2026',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan seminar nasional.',
            'lead' => 'Paragraf pembuka berita.',
            'body' => "Paragraf pertama berita.\n\n## Subjudul\n\n> Kutipan — Narasumber",
            'image_alt' => 'Suasana seminar',
            'status' => 'published',
            'is_featured' => '1',
        ])->assertRedirect(route('admin.news.index'))->assertSessionHas('success');

        $news = News::query()->firstOrFail();

        $this->assertSame($editor->id, $news->user_id);
        $this->assertSame('seminar-nasional-hukum-tata-negara-2026', $news->slug);
        $this->assertNotNull($news->published_at);
        $this->assertTrue($news->is_featured);

        $this->get(route('berita.show', $news->slug))->assertOk()->assertSee('Seminar Nasional Hukum Tata Negara 2026');
        $this->get(route('berita.index'))->assertOk()->assertSee('Seminar Nasional Hukum Tata Negara 2026');

        $this->actingAs($editor)->put(route('admin.news.update', $news), [
            'title' => 'Seminar Nasional Hukum Tata Negara 2026',
            'category' => 'Akademik',
            'body' => 'Isi berita yang diperbarui.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.news.index'))->assertSessionHas('success');

        $news->refresh();
        $this->assertSame('seminar-nasional-hukum-tata-negara-2026', $news->slug);
        $this->assertNull($news->published_at);
        $this->assertFalse($news->is_featured);

        $this->get(route('berita.show', $news->slug))->assertNotFound();
        $this->get(route('berita.index'))->assertOk()->assertDontSee('Seminar Nasional Hukum Tata Negara 2026');
        $this->get(route('home'))->assertOk()->assertDontSee('Seminar Nasional Hukum Tata Negara 2026');

        $this->actingAs($editor)->delete(route('admin.news.destroy', $news))
            ->assertRedirect(route('admin.news.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }

    public function test_news_validation_rejects_invalid_payload(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), [
                'title' => '',
                'body' => '',
                'status' => 'status-tidak-dikenal',
                'published_at' => 'bukan-tanggal',
            ])
            ->assertRedirect(route('admin.news.create'))
            ->assertSessionHasErrors(['title', 'body', 'status', 'published_at']);

        $this->assertDatabaseCount('news', 0);
    }

    public function test_editor_can_create_update_and_delete_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.announcements.store'), [
            'title' => 'Jadwal Ujian Akhir Semester Ganjil 2026',
            'category' => 'Akademik',
            'excerpt' => 'Pengumuman jadwal ujian.',
            'body' => 'Pengumuman resmi jadwal ujian akhir semester.',
            'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'))->assertSessionHas('success');

        $announcement = Announcement::query()->firstOrFail();

        $this->assertSame('jadwal-ujian-akhir-semester-ganjil-2026', $announcement->slug);
        $this->assertNotNull($announcement->published_at);

        $this->get(route('berita.show', $announcement->slug))
            ->assertOk()
            ->assertSee('Jadwal Ujian Akhir Semester Ganjil 2026');
        $this->get(route('berita.index'))->assertOk()->assertSee('Jadwal Ujian Akhir Semester Ganjil 2026');

        $this->actingAs($editor)->put(route('admin.announcements.update', $announcement), [
            'title' => 'Jadwal Ujian Akhir Semester Ganjil 2026',
            'category' => 'Akademik',
            'body' => 'Pengumuman resmi yang telah diperbarui.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.announcements.index'))->assertSessionHas('success');

        $announcement->refresh();
        $this->assertNull($announcement->published_at);
        $this->assertSame('jadwal-ujian-akhir-semester-ganjil-2026', $announcement->slug);

        $this->get(route('berita.show', $announcement->slug))->assertNotFound();
        $this->get(route('berita.index'))->assertOk()->assertDontSee('Jadwal Ujian Akhir Semester Ganjil 2026');

        $this->actingAs($editor)->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    public function test_announcement_validation_rejects_invalid_payload(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.announcements.create'))
            ->post(route('admin.announcements.store'), [
                'title' => '',
                'body' => '',
                'status' => 'lainnya',
            ])
            ->assertRedirect(route('admin.announcements.create'))
            ->assertSessionHasErrors(['title', 'body', 'status']);

        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_draft_article_does_not_appear_on_public_pages(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.legal-articles.store'), [
            'title' => 'Artikel Draf Rahasia Internal',
            'category' => 'Hukum Pidana',
            'body' => 'Kajian yang masih dalam proses penyuntingan.',
            'status' => 'draft',
        ])->assertRedirect(route('admin.legal-articles.index'));

        $this->actingAs($editor)->post(route('admin.legal-articles.store'), [
            'title' => 'Artikel Terbit untuk Publik',
            'category' => 'Hukum Perdata',
            'body' => 'Kajian yang sudah siap dibaca publik.',
            'status' => 'published',
        ])->assertRedirect(route('admin.legal-articles.index'));

        $draft = LegalArticle::query()->where('title', 'Artikel Draf Rahasia Internal')->firstOrFail();
        $published = LegalArticle::query()->where('title', 'Artikel Terbit untuk Publik')->firstOrFail();

        $this->assertNull($draft->published_at);
        $this->assertNotNull($published->published_at);

        $this->get(route('artikel-hukum.index'))
            ->assertOk()
            ->assertSee('Artikel Terbit untuk Publik')
            ->assertDontSee('Artikel Draf Rahasia Internal');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Artikel Draf Rahasia Internal');

        $this->get(route('artikel-hukum.show', $draft->slug))->assertNotFound();
        $this->get(route('artikel-hukum.show', $published->slug))
            ->assertOk()
            ->assertSee('Artikel Terbit untuk Publik')
            ->assertSee($editor->name);
    }

    public function test_articles_with_same_title_receive_different_unique_slugs(): void
    {
        $admin = User::factory()->admin()->create();

        $payload = [
            'title' => 'Prinsip Keadilan Restoratif dalam Pembaruan Hukum Pidana',
            'category' => 'Hukum Pidana',
            'body' => 'Pembahasan keadilan restoratif.',
            'status' => 'published',
        ];

        $this->actingAs($admin)->post(route('admin.legal-articles.store'), $payload)
            ->assertRedirect(route('admin.legal-articles.index'));
        $this->actingAs($admin)->post(route('admin.legal-articles.store'), $payload)
            ->assertRedirect(route('admin.legal-articles.index'));

        $slugs = LegalArticle::query()->orderBy('id')->pluck('slug')->all();

        $this->assertCount(2, $slugs);
        $this->assertSame('prinsip-keadilan-restoratif-dalam-pembaruan-hukum-pidana', $slugs[0]);
        $this->assertSame('prinsip-keadilan-restoratif-dalam-pembaruan-hukum-pidana-2', $slugs[1]);
        $this->assertNotSame($slugs[0], $slugs[1]);

        $this->get(route('artikel-hukum.show', $slugs[0]))->assertOk();
        $this->get(route('artikel-hukum.show', $slugs[1]))->assertOk();
    }

    public function test_unique_slug_is_also_enforced_for_news_created_with_same_title(): void
    {
        $author = User::factory()->editor()->create();

        $first = News::query()->create([
            'user_id' => $author->id,
            'title' => 'Berita Dengan Judul Sama',
            'body' => 'Isi pertama.',
            'published_at' => now(),
        ]);

        $second = News::query()->create([
            'user_id' => $author->id,
            'title' => 'Berita Dengan Judul Sama',
            'body' => 'Isi kedua.',
            'published_at' => now(),
        ]);

        $this->assertSame('berita-dengan-judul-sama', $first->slug);
        $this->assertSame('berita-dengan-judul-sama-2', $second->slug);
    }

    public function test_editor_cannot_assign_article_to_another_author_while_admin_can(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.legal-articles.store'), [
            'title' => 'Artikel Milik Editor',
            'category' => 'Hukum Tata Negara',
            'body' => 'Isi artikel.',
            'user_id' => $admin->id,
            'status' => 'published',
        ])->assertRedirect(route('admin.legal-articles.index'));

        $editorArticle = LegalArticle::query()->where('title', 'Artikel Milik Editor')->firstOrFail();
        $this->assertSame($editor->id, $editorArticle->user_id);

        $this->actingAs($admin)->post(route('admin.legal-articles.store'), [
            'title' => 'Artikel Ditugaskan ke Editor',
            'category' => 'Hukum Tata Negara',
            'body' => 'Isi artikel.',
            'user_id' => $editor->id,
            'status' => 'published',
        ])->assertRedirect(route('admin.legal-articles.index'));

        $adminArticle = LegalArticle::query()->where('title', 'Artikel Ditugaskan ke Editor')->firstOrFail();
        $this->assertSame($editor->id, $adminArticle->user_id);

        // Editor yang menyunting artikel milik admin tetap mempertahankan penulis asli.
        $this->actingAs($editor)->put(route('admin.legal-articles.update', $editorArticle), [
            'title' => 'Artikel Milik Editor (Revisi)',
            'category' => 'Hukum Tata Negara',
            'body' => 'Isi artikel yang direvisi.',
            'user_id' => $admin->id,
            'status' => 'published',
        ])->assertRedirect(route('admin.legal-articles.index'));

        $editorArticle->refresh();
        $this->assertSame($editor->id, $editorArticle->user_id);
        $this->assertSame('Artikel Milik Editor (Revisi)', $editorArticle->title);
        $this->assertSame('artikel-milik-editor', $editorArticle->slug);
    }

    public function test_editor_can_update_and_delete_legal_article(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.legal-articles.store'), [
            'title' => 'Artikel Hukum untuk Diperbarui',
            'category' => 'Hukum Bisnis',
            'body' => 'Isi awal artikel.',
            'status' => 'published',
            'is_featured' => '1',
        ])->assertRedirect(route('admin.legal-articles.index'));

        $article = LegalArticle::query()->firstOrFail();
        $this->assertTrue($article->is_featured);

        $this->actingAs($editor)->put(route('admin.legal-articles.update', $article), [
            'title' => 'Artikel Hukum yang Telah Diperbarui',
            'category' => 'Hukum Internasional',
            'body' => 'Isi artikel setelah pembaruan.',
            'status' => 'published',
        ])->assertRedirect(route('admin.legal-articles.index'))->assertSessionHas('success');

        $article->refresh();
        $this->assertSame('Artikel Hukum yang Telah Diperbarui', $article->title);
        $this->assertSame('Hukum Internasional', $article->category);
        $this->assertSame('artikel-hukum-untuk-diperbarui', $article->slug);
        $this->assertFalse($article->is_featured);

        $this->get(route('artikel-hukum.show', $article->slug))
            ->assertOk()
            ->assertSee('Artikel Hukum yang Telah Diperbarui')
            ->assertSee('Hukum Internasional');

        $this->actingAs($editor)->delete(route('admin.legal-articles.destroy', $article))
            ->assertRedirect(route('admin.legal-articles.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('legal_articles', ['id' => $article->id]);
        $this->get(route('artikel-hukum.show', $article->slug))->assertNotFound();
    }

    public function test_article_validation_rejects_invalid_payload(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.legal-articles.create'))
            ->post(route('admin.legal-articles.store'), [
                'title' => '',
                'category' => '',
                'body' => '',
                'status' => 'sembarang',
                'published_at' => 'bukan-tanggal',
                'user_id' => 999999,
            ])
            ->assertRedirect(route('admin.legal-articles.create'))
            ->assertSessionHasErrors(['title', 'category', 'body', 'status', 'published_at', 'user_id']);

        $this->assertDatabaseCount('legal_articles', 0);
    }

    public function test_article_directory_exposes_data_for_title_search_and_category_filter(): void
    {
        $editor = User::factory()->editor()->create();

        foreach ([
            ['title' => 'Analisis Putusan Pidana Korporasi', 'category' => 'Hukum Pidana'],
            ['title' => 'Penyelesaian Sengketa Perdata Digital', 'category' => 'Hukum Perdata'],
        ] as $item) {
            $this->actingAs($editor)->post(route('admin.legal-articles.store'), [
                'title' => $item['title'],
                'category' => $item['category'],
                'body' => 'Isi kajian hukum.',
                'status' => 'published',
            ])->assertRedirect(route('admin.legal-articles.index'));
        }

        $response = $this->get(route('artikel-hukum.index'))->assertOk();

        $response->assertSee('contentDirectory(', false);
        $response->assertSee('Analisis Putusan Pidana Korporasi');
        $response->assertSee('Penyelesaian Sengketa Perdata Digital');
        $response->assertSee('Hukum Pidana');
        $response->assertSee('Hukum Perdata');
        $response->assertSee('Semua Kategori');
    }

    public function test_article_search_and_category_controls_use_alpine_directory(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.legal-articles.store'), [
            'title' => 'Artikel Uji Pencarian',
            'category' => 'Hukum Pidana',
            'body' => 'Isi artikel.',
            'status' => 'published',
        ]);

        $this->get(route('artikel-hukum.index'))
            ->assertOk()
            ->assertSee('Cari artikel hukum', false)
            ->assertSee('Filter Kategori Artikel', false)
            ->assertSee('setCategory(', false);
    }
}
