<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\LegalService;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_legal_service_and_it_appears_publicly(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.legal-services.store'), [
            'name' => 'Mediasi Sengketa Keluarga',
            'icon' => 'handshake',
            'short_description' => 'Mediasi sengketa keluarga secara kekeluargaan.',
            'hero_description' => 'Pendampingan mediasi sengketa keluarga.',
            'description' => "Paragraf pertama layanan mediasi keluarga.\n\nParagraf kedua penjelasan lanjutan.",
            'scope' => "Intro: Cakupan layanan mediasi:\nMediasi hak asuh anak\nMediasi pembagian harta bersama",
            'requirements' => "Intro: Dokumen yang perlu disiapkan:\nFotokopi Kartu Keluarga\nBukti pernikahan",
            'schedule' => "Hari: Senin – Jumat\nJam: 09.00 – 15.00 WIB\nCatatan: Layanan tutup pada hari libur nasional.",
            'contact' => "Koordinator Mediasi\n+62 21 720 4810\nmediasi@sthlexora.ac.id",
            'notes' => "Layanan bersifat rahasia.\nTidak dipungut biaya.",
            'image_alt' => 'Ruang mediasi',
            'is_active' => '1',
        ])->assertRedirect(route('admin.legal-services.index'))->assertSessionHas('success');

        $service = LegalService::query()->firstOrFail();

        $this->assertSame('mediasi-sengketa-keluarga', $service->slug);
        $this->assertTrue($service->is_active);
        $this->assertSame($admin->id, auth()->id());
        $this->assertDatabaseCount('legal_services', 1);

        $this->get(route('layanan-bantuan-hukum.index'))
            ->assertOk()
            ->assertSee('Mediasi Sengketa Keluarga')
            ->assertSee('Mediasi sengketa keluarga secara kekeluargaan.');

        $this->get(route('layanan-bantuan-hukum.show', 'mediasi-sengketa-keluarga'))
            ->assertOk()
            ->assertSee('Mediasi Sengketa Keluarga')
            ->assertSee('Mediasi hak asuh anak');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mediasi Sengketa Keluarga');
    }

    public function test_admin_can_update_and_deactivate_legal_service(): void
    {
        $admin = User::factory()->admin()->create();
        $service = LegalService::query()->create([
            'name' => 'Konsultasi Hukum Pertanahan',
            'icon' => 'gavel',
            'short_description' => 'Konsultasi awal.',
            'description' => 'Deskripsi awal layanan pertanahan.',
            'is_active' => true,
        ]);

        $this->get(route('layanan-bantuan-hukum.show', $service->slug))->assertOk();

        $this->actingAs($admin)->put(route('admin.legal-services.update', $service), [
            'name' => 'Konsultasi Hukum Pertanahan dan Agraria',
            'icon' => 'balance',
            'short_description' => 'Konsultasi pertanahan yang diperbarui.',
            'description' => 'Deskripsi layanan yang telah diperbarui.',
        ])->assertRedirect(route('admin.legal-services.index'))->assertSessionHas('success');

        $service->refresh();

        $this->assertSame('Konsultasi Hukum Pertanahan dan Agraria', $service->name);
        $this->assertSame('balance', $service->icon);
        $this->assertSame('konsultasi-hukum-pertanahan', $service->slug);
        $this->assertFalse($service->is_active);

        // Layanan nonaktif tidak tampil di publik dan detailnya mengembalikan 404.
        $this->get(route('layanan-bantuan-hukum.index'))
            ->assertOk()
            ->assertDontSee('Konsultasi Hukum Pertanahan dan Agraria');
        $this->get(route('layanan-bantuan-hukum.show', $service->slug))->assertNotFound();

        $this->actingAs($admin)->delete(route('admin.legal-services.destroy', $service))
            ->assertRedirect(route('admin.legal-services.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('legal_services', ['id' => $service->id]);
    }

    public function test_default_icon_is_used_when_icon_is_empty(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.legal-services.store'), [
            'name' => 'Layanan Tanpa Ikon',
            'description' => 'Deskripsi layanan.',
            'is_active' => '1',
        ])->assertRedirect(route('admin.legal-services.index'));

        $this->assertDatabaseHas('legal_services', [
            'name' => 'Layanan Tanpa Ikon',
            'icon' => 'gavel',
            'is_active' => 1,
        ]);
    }

    public function test_legal_service_validation_rejects_invalid_payload(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.legal-services.create'))
            ->post(route('admin.legal-services.store'), [
                'name' => '',
                'description' => '',
                'icon' => 'Ikon Tidak Valid!',
            ])
            ->assertRedirect(route('admin.legal-services.create'))
            ->assertSessionHasErrors(['name', 'description', 'icon']);

        $this->assertDatabaseCount('legal_services', 0);
    }
}
