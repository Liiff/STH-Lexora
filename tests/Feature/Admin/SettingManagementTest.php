<?php

namespace Tests\Feature\Admin;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingManagementTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_replace([
            'hero_eyebrow' => 'Sekolah Tinggi Hukum Lexora',
            'hero_title' => 'Judul Hero Baru STH Lexora',
            'hero_description' => 'Deskripsi hero baru yang tampil di beranda.',
            'hero_image_alt' => 'Gedung STH Lexora',
            'welcome_eyebrow' => 'Sambutan Pimpinan',
            'welcome_title' => 'Judul Sambutan Baru',
            'welcome_quote' => 'Kutipan sambutan baru dari pimpinan.',
            'welcome_paragraph' => 'Paragraf sambutan baru yang tampil di beranda.',
            'welcome_name' => 'Dr. Pimpinan Baru',
            'welcome_role' => 'Ketua STH Lexora',
            'welcome_image_alt' => 'Foto pimpinan',
            'about' => "Paragraf tentang institusi pertama.\n\nParagraf tentang institusi kedua.",
            'vision' => 'Visi baru institusi STH Lexora.',
            'missions' => "Misi Pertama Baru | Penjelasan misi pertama yang baru.\nMisi Kedua Baru | Penjelasan misi kedua yang baru.",
            'footer_description' => 'Deskripsi footer baru institusi.',
            'footer_address' => 'Jl. Keadilan Baru No. 10, Jakarta',
            'footer_phone' => '+62 21 555 0101',
            'footer_email' => 'humas.baru@sthlexora.ac.id',
            'footer_legal_email' => 'bantuan.baru@sthlexora.ac.id',
        ], $overrides);
    }

    public function test_admin_can_open_settings_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Website')
            ->assertSee('Hero Beranda')
            ->assertSee('Sambutan Pimpinan')
            ->assertSee('Profil Institusi')
            ->assertSee('Footer &amp; Kontak', false);
    }

    public function test_admin_can_update_site_settings_and_public_pages_reflect_changes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), $this->validPayload())
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('success');

        $site = Setting::getValue('site');
        $hero = Setting::getValue('home_hero');
        $welcome = Setting::getValue('welcome');
        $profile = Setting::getValue('profile');

        $this->assertSame('+62 21 555 0101', $site['phone']);
        $this->assertSame('humas.baru@sthlexora.ac.id', $site['email']);
        $this->assertSame('Judul Hero Baru STH Lexora', $hero['title']);
        $this->assertSame('Judul Sambutan Baru', $welcome['title']);
        $this->assertSame('Dr. Pimpinan Baru', $welcome['name']);
        $this->assertSame('Visi baru institusi STH Lexora.', $profile['vision']);
        $this->assertSame('Misi Pertama Baru', $profile['missions'][0]['title']);
        $this->assertSame('Penjelasan misi kedua yang baru.', $profile['missions'][1]['description']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Judul Hero Baru STH Lexora')
            ->assertSee('Deskripsi hero baru yang tampil di beranda.')
            ->assertSee('Judul Sambutan Baru')
            ->assertSee('Paragraf sambutan baru yang tampil di beranda.')
            ->assertSee('Deskripsi footer baru institusi.')
            ->assertSee('Jl. Keadilan Baru No. 10, Jakarta')
            ->assertSee('+62 21 555 0101')
            ->assertSee('humas.baru@sthlexora.ac.id')
            ->assertSee('bantuan.baru@sthlexora.ac.id');

        $this->get(route('profil'))
            ->assertOk()
            ->assertSee('Paragraf tentang institusi pertama.')
            ->assertSee('Paragraf tentang institusi kedua.')
            ->assertSee('Visi baru institusi STH Lexora.')
            ->assertSee('Misi Pertama Baru')
            ->assertSee('Penjelasan misi kedua yang baru.');
    }

    public function test_settings_validation_rejects_invalid_payload(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'footer_email' => 'bukan-email',
                'footer_legal_email' => 'juga-bukan-email',
            ])
            ->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHasErrors([
                'hero_title',
                'hero_description',
                'welcome_title',
                'welcome_quote',
                'welcome_paragraph',
                'welcome_name',
                'welcome_role',
                'about',
                'vision',
                'missions',
                'footer_description',
                'footer_address',
                'footer_phone',
                'footer_email',
                'footer_legal_email',
            ]);

        $this->assertDatabaseCount('settings', 0);
    }
}
