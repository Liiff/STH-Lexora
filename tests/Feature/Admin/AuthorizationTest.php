<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_editor_can_open_content_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();

        foreach ([
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.news.edit', News::query()->firstOrFail()),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.announcements.edit', \App\Models\Announcement::query()->firstOrFail()),
            route('admin.legal-articles.index'),
            route('admin.legal-articles.create'),
            route('admin.legal-articles.edit', LegalArticle::query()->firstOrFail()),
        ] as $url) {
            $this->actingAs($editor)->get($url)->assertOk();
        }
    }

    public function test_editor_receives_forbidden_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();
        $otherUser = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.edit', $otherUser))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'Akun Baru',
            'email' => 'baru@example.test',
            'role' => 'editor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.users.update', $otherUser), [
            'name' => 'Diubah Editor',
            'email' => $otherUser->email,
            'role' => 'admin',
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.users.destroy', $otherUser))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'baru@example.test']);
        $this->assertDatabaseHas('users', ['id' => $otherUser->id, 'name' => $otherUser->name, 'role' => User::ROLE_EDITOR]);
    }

    public function test_editor_receives_forbidden_on_study_program_management(): void
    {
        $editor = User::factory()->editor()->create();
        $program = StudyProgram::query()->firstOrFail();

        $this->actingAs($editor)->get(route('admin.study-programs.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.study-programs.create'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.study-programs.edit', $program))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.study-programs.store'), [
            'name' => 'Program Editor',
            'degree' => 'Sarjana (S.H.)',
            'description' => 'Tidak boleh dibuat editor.',
        ])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.study-programs.update', $program), [
            'name' => 'Diubah Editor',
            'degree' => $program->degree,
            'description' => $program->description,
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.study-programs.destroy', $program))->assertForbidden();

        $this->assertDatabaseMissing('study_programs', ['name' => 'Program Editor']);
        $this->assertDatabaseHas('study_programs', ['id' => $program->id, 'name' => $program->name]);
    }

    public function test_editor_receives_forbidden_on_facility_management(): void
    {
        $editor = User::factory()->editor()->create();
        $facility = Facility::query()->firstOrFail();

        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.facilities.create'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.facilities.edit', $facility))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Editor',
            'description' => 'Tidak boleh dibuat editor.',
        ])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.facilities.update', $facility), [
            'name' => 'Diubah Editor',
            'description' => $facility->description,
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.facilities.destroy', $facility))->assertForbidden();

        $this->assertDatabaseMissing('facilities', ['name' => 'Fasilitas Editor']);
        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'name' => $facility->name]);
    }

    public function test_editor_receives_forbidden_on_legal_service_management(): void
    {
        $editor = User::factory()->editor()->create();
        $service = LegalService::query()->firstOrFail();

        $this->actingAs($editor)->get(route('admin.legal-services.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.legal-services.create'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.legal-services.edit', $service))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.legal-services.store'), [
            'name' => 'Layanan Editor',
            'description' => 'Tidak boleh dibuat editor.',
        ])->assertForbidden();
        $this->actingAs($editor)->put(route('admin.legal-services.update', $service), [
            'name' => 'Diubah Editor',
            'description' => $service->description,
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.legal-services.destroy', $service))->assertForbidden();

        $this->assertDatabaseMissing('legal_services', ['name' => 'Layanan Editor']);
        $this->assertDatabaseHas('legal_services', ['id' => $service->id, 'name' => $service->name]);
    }

    public function test_editor_receives_forbidden_on_site_settings(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.settings.edit'))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.settings.update'), [
            'hero_title' => 'Tidak Boleh Diubah',
        ])->assertForbidden();

        $this->assertDatabaseMissing('settings', ['key' => 'home_hero', 'value' => 'Tidak Boleh Diubah']);
    }

    public function test_editor_navigation_hides_admin_only_menus(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();

        $response->assertSee(route('admin.news.index'), false);
        $response->assertSee(route('admin.announcements.index'), false);
        $response->assertSee(route('admin.legal-articles.index'), false);
        $response->assertDontSee(route('admin.users.index'), false);
        $response->assertDontSee(route('admin.study-programs.index'), false);
        $response->assertDontSee(route('admin.facilities.index'), false);
        $response->assertDontSee(route('admin.legal-services.index'), false);
        $response->assertDontSee(route('admin.settings.edit'), false);
    }

    public function test_admin_can_open_all_admin_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $urls = [
            route('admin.dashboard'),
            route('admin.news.index'),
            route('admin.news.create'),
            route('admin.news.edit', News::query()->firstOrFail()),
            route('admin.announcements.index'),
            route('admin.announcements.create'),
            route('admin.announcements.edit', \App\Models\Announcement::query()->firstOrFail()),
            route('admin.legal-articles.index'),
            route('admin.legal-articles.create'),
            route('admin.legal-articles.edit', LegalArticle::query()->firstOrFail()),
            route('admin.study-programs.index'),
            route('admin.study-programs.create'),
            route('admin.study-programs.edit', StudyProgram::query()->firstOrFail()),
            route('admin.facilities.index'),
            route('admin.facilities.create'),
            route('admin.facilities.edit', Facility::query()->firstOrFail()),
            route('admin.legal-services.index'),
            route('admin.legal-services.create'),
            route('admin.legal-services.edit', LegalService::query()->firstOrFail()),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.settings.edit'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertSee('Administrator STH Lexora');

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertSee('Selamat Datang, '.$admin->name)
            ->assertSee(route('admin.users.index'), false)
            ->assertSee(route('admin.settings.edit'), false)
            ->assertSee(route('admin.legal-services.create'), false);
    }

    public function test_dashboard_shows_six_module_summary_cards(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        foreach (['Berita', 'Pengumuman', 'Program Studi', 'Fasilitas', 'Layanan Bantuan Hukum', 'Artikel Hukum'] as $module) {
            $response->assertSee($module);
        }

        $response->assertSee('Konten Terbaru');
        $response->assertSee('Aktivitas Terbaru');
        $response->assertSee('Aksi Cepat');
    }
}
