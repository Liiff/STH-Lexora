<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    private function pngUpload(string $name = 'foto.png', int $paddingBytes = 0): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'lexora_img_');
        $content = base64_decode(self::PNG_1X1, true);
        if ($paddingBytes > 0) {
            $content .= str_repeat('0', $paddingBytes);
        }
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function textFileNamedAsImage(string $name = 'palsu.png'): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'lexora_txt_');
        file_put_contents($path, 'ini hanya berkas teks biasa, bukan gambar.');

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    private function pdfUpload(string $name = 'dokumen.pdf'): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'lexora_pdf_');
        file_put_contents($path, "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\ntrailer\n<< /Root 1 0 R >>\n%%EOF");

        return new UploadedFile($path, $name, 'application/pdf', null, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function newsPayload(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Berita Dengan Gambar Sampul',
            'category' => 'Berita Kampus',
            'body' => 'Isi berita dengan gambar sampul.',
            'image_alt' => 'Gambar sampul berita',
            'status' => 'published',
        ], $overrides);
    }

    public function test_valid_png_image_is_stored_replaced_and_removed(): void
    {
        Storage::fake('uploads');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.news.store'), $this->newsPayload([
            'image' => $this->pngUpload('sampul.png'),
        ]))->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news = News::query()->firstOrFail();
        $firstPath = $news->image_path;

        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('news/', $firstPath);
        Storage::disk('uploads')->assertExists($firstPath);

        // Ganti gambar dengan unggahan baru: berkas lama dihapus.
        $this->actingAs($editor)->put(route('admin.news.update', $news), $this->newsPayload([
            'title' => $news->title,
            'image' => $this->pngUpload('sampul-baru.png'),
        ]))->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news->refresh();
        $secondPath = $news->image_path;

        $this->assertNotNull($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('uploads')->assertExists($secondPath);
        Storage::disk('uploads')->assertMissing($firstPath);

        // Hapus gambar tanpa mengunggah pengganti.
        $this->actingAs($editor)->put(route('admin.news.update', $news), $this->newsPayload([
            'title' => $news->title,
            'remove_image' => '1',
        ]))->assertRedirect(route('admin.news.index'))->assertSessionHasNoErrors();

        $news->refresh();
        $this->assertNull($news->image_path);
        Storage::disk('uploads')->assertMissing($secondPath);
    }

    public function test_deleting_content_removes_its_uploaded_image(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.legal-services.store'), [
            'name' => 'Layanan Dengan Gambar',
            'description' => 'Deskripsi layanan dengan gambar.',
            'image' => $this->pngUpload('layanan.png'),
            'is_active' => '1',
        ])->assertRedirect(route('admin.legal-services.index'))->assertSessionHasNoErrors();

        $service = \App\Models\LegalService::query()->firstOrFail();
        $path = $service->image_path;

        $this->assertNotNull($path);
        Storage::disk('uploads')->assertExists($path);

        $this->actingAs($admin)->delete(route('admin.legal-services.destroy', $service))
            ->assertRedirect(route('admin.legal-services.index'));

        Storage::disk('uploads')->assertMissing($path);
        $this->assertDatabaseMissing('legal_services', ['id' => $service->id]);
    }

    public function test_file_with_image_extension_but_invalid_content_is_rejected(): void
    {
        Storage::fake('uploads');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), $this->newsPayload([
                'image' => $this->textFileNamedAsImage('palsu.png'),
            ]))
            ->assertRedirect(route('admin.news.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_pdf_file_is_rejected_as_image(): void
    {
        Storage::fake('uploads');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), $this->newsPayload([
                'image' => $this->pdfUpload('dokumen.pdf'),
            ]))
            ->assertRedirect(route('admin.news.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_image_larger_than_two_megabytes_is_rejected(): void
    {
        Storage::fake('uploads');

        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), $this->newsPayload([
                'image' => $this->pngUpload('besar.png', 2100 * 1024),
            ]))
            ->assertRedirect(route('admin.news.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('news', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_article_and_service_forms_apply_the_same_image_rules(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.legal-articles.create'))
            ->post(route('admin.legal-articles.store'), [
                'title' => 'Artikel Dengan Gambar Tidak Valid',
                'category' => 'Hukum Pidana',
                'body' => 'Isi artikel.',
                'status' => 'published',
                'image' => $this->textFileNamedAsImage('artikel.png'),
            ])
            ->assertRedirect(route('admin.legal-articles.create'))
            ->assertSessionHasErrors('image');

        $this->actingAs($admin)
            ->from(route('admin.legal-services.create'))
            ->post(route('admin.legal-services.store'), [
                'name' => 'Layanan Dengan Gambar Tidak Valid',
                'description' => 'Deskripsi layanan.',
                'is_active' => '1',
                'image' => $this->pdfUpload('layanan.pdf'),
            ])
            ->assertRedirect(route('admin.legal-services.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('legal_articles', 0);
        $this->assertDatabaseCount('legal_services', 0);
        $this->assertSame([], Storage::disk('uploads')->allFiles());
    }

    public function test_settings_hero_image_can_be_uploaded_and_removed(): void
    {
        Storage::fake('uploads');

        $admin = User::factory()->admin()->create();

        $payload = [
            'hero_eyebrow' => 'Sekolah Tinggi Hukum Lexora',
            'hero_title' => 'Judul Hero dengan Gambar Baru',
            'hero_description' => 'Deskripsi hero.',
            'hero_image_alt' => 'Gambar hero kustom',
            'welcome_eyebrow' => 'Sambutan',
            'welcome_title' => 'Judul Sambutan',
            'welcome_quote' => 'Kutipan sambutan.',
            'welcome_paragraph' => 'Paragraf sambutan.',
            'welcome_name' => 'Pimpinan',
            'welcome_role' => 'Ketua',
            'welcome_image_alt' => 'Foto pimpinan',
            'about' => 'Tentang institusi.',
            'vision' => 'Visi institusi.',
            'missions' => 'Misi | Penjelasan misi.',
            'footer_description' => 'Deskripsi footer.',
            'footer_address' => 'Alamat kampus.',
            'footer_phone' => '+62 21 555 0101',
            'footer_email' => 'humas@sthlexora.ac.id',
            'footer_legal_email' => 'bantuan@sthlexora.ac.id',
        ];

        $this->actingAs($admin)->put(route('admin.settings.update'), array_replace($payload, [
            'hero_image' => $this->pngUpload('hero.png'),
        ]))->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

        $hero = Setting::getValue('home_hero');
        $path = $hero['image'] ?? null;

        $this->assertNotNull($path);
        $this->assertStringStartsWith('settings/', $path);
        Storage::disk('uploads')->assertExists($path);

        $this->get(route('home'))->assertOk()->assertSee('Judul Hero dengan Gambar Baru');

        $this->actingAs($admin)->put(route('admin.settings.update'), array_replace($payload, [
            'remove_hero_image' => '1',
        ]))->assertRedirect(route('admin.settings.edit'))->assertSessionHasNoErrors();

        $hero = Setting::getValue('home_hero');
        $this->assertNull($hero['image'] ?? null);
        Storage::disk('uploads')->assertMissing($path);

        $this->get(route('home'))->assertOk()->assertSee('images/perpustakaan-hukum.png', false);
    }
}
