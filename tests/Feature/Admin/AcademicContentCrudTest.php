<?php

namespace Tests\Feature\Admin;

use App\Models\Facility;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicContentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_study_program(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Doktor Ilmu Hukum',
            'degree' => 'Doktor (Dr.)',
            'description' => 'Program doktor untuk pengembangan ilmu hukum.',
            'hero_description' => 'Mencetak doktor hukum yang berintegritas.',
        ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHas('success');

        $program = StudyProgram::query()->firstOrFail();

        $this->assertSame('doktor-ilmu-hukum', $program->slug);

        $this->get(route('program-studi.index'))
            ->assertOk()
            ->assertSee('Doktor Ilmu Hukum');
        $this->get(route('program-studi.show', 'doktor-ilmu-hukum'))
            ->assertOk()
            ->assertSee('Doktor Ilmu Hukum')
            ->assertSee('Program doktor untuk pengembangan ilmu hukum.');

        // Konten rinci (detail JSON) harus tetap dipertahankan saat formulir admin menyimpan perubahan.
        $program->update(['detail' => [
            'eyebrow' => 'Program Doktor',
            'about' => ['Paragraf khusus program doktor yang dipertahankan.'],
        ]]);

        $this->actingAs($admin)->put(route('admin.study-programs.update', $program), [
            'name' => 'Doktor Ilmu Hukum',
            'degree' => 'Doktor (Dr.)',
            'description' => 'Deskripsi program doktor yang diperbarui.',
            'hero_description' => 'Hero program doktor yang diperbarui.',
        ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHas('success');

        $program->refresh();

        $this->assertSame('Deskripsi program doktor yang diperbarui.', $program->description);
        $this->assertSame('Program Doktor', $program->detail['eyebrow'] ?? null);
        $this->assertSame('doktor-ilmu-hukum', $program->slug);

        $this->get(route('program-studi.index'))
            ->assertOk()
            ->assertSee('Doktor Ilmu Hukum')
            ->assertSee('Deskripsi program doktor yang diperbarui.');
        $this->get(route('program-studi.show', 'doktor-ilmu-hukum'))
            ->assertOk()
            ->assertSee('Doktor Ilmu Hukum')
            ->assertSee('Hero program doktor yang diperbarui.')
            ->assertSee('Paragraf khusus program doktor yang dipertahankan.');

        $this->actingAs($admin)->delete(route('admin.study-programs.destroy', $program))
            ->assertRedirect(route('admin.study-programs.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('study_programs', ['id' => $program->id]);
        $this->get(route('program-studi.show', 'doktor-ilmu-hukum'))->assertNotFound();
    }

    public function test_study_program_validation_rejects_invalid_payload(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.study-programs.create'))
            ->post(route('admin.study-programs.store'), [
                'name' => '',
                'degree' => '',
                'description' => '',
            ])
            ->assertRedirect(route('admin.study-programs.create'))
            ->assertSessionHasErrors(['name', 'degree', 'description']);

        $this->assertDatabaseCount('study_programs', 0);
    }

    public function test_admin_can_create_update_and_delete_facility(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Hukum Digital',
            'category' => 'Sarana Akademik',
            'description' => 'Laboratorium untuk simulasi persidangan dan riset hukum digital.',
            'image_alt' => 'Laboratorium hukum digital',
            'is_prominent' => '1',
        ])->assertRedirect(route('admin.facilities.index'))->assertSessionHas('success');

        $facility = Facility::query()->firstOrFail();

        $this->assertSame('laboratorium-hukum-digital', $facility->slug);
        $this->assertTrue($facility->is_prominent);

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Laboratorium Hukum Digital');

        $this->actingAs($admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Laboratorium Hukum Digital',
            'category' => 'Sarana Praktik Hukum',
            'description' => 'Deskripsi laboratorium yang diperbarui.',
            'image_alt' => 'Laboratorium hukum digital',
        ])->assertRedirect(route('admin.facilities.index'))->assertSessionHas('success');

        $facility->refresh();

        $this->assertSame('Deskripsi laboratorium yang diperbarui.', $facility->description);
        $this->assertFalse($facility->is_prominent);
        $this->assertSame('laboratorium-hukum-digital', $facility->slug);

        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertSee('Deskripsi laboratorium yang diperbarui.');

        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('facilities', ['id' => $facility->id]);
        $this->get(route('fasilitas'))
            ->assertOk()
            ->assertDontSee('Laboratorium Hukum Digital');
    }

    public function test_facility_validation_rejects_invalid_payload(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.facilities.create'))
            ->post(route('admin.facilities.store'), [
                'name' => '',
                'description' => '',
            ])
            ->assertRedirect(route('admin.facilities.create'))
            ->assertSessionHasErrors(['name', 'description']);

        $this->assertDatabaseCount('facilities', 0);
    }

    public function test_admin_index_pages_support_search_and_pagination(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, 10) as $number) {
            StudyProgram::query()->create([
                'name' => "Program Studi Uji {$number}",
                'degree' => 'Sarjana (S.H.)',
                'description' => "Deskripsi program uji {$number}.",
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.study-programs.index'))
            ->assertOk()
            ->assertSee('Program Studi Uji 1')
            ->assertDontSee('Program Studi Uji 10')
            ->assertSee('page=2', false);

        $this->actingAs($admin)
            ->get(route('admin.study-programs.index', ['q' => 'Uji 10']))
            ->assertOk()
            ->assertSee('Program Studi Uji 10')
            ->assertDontSee('Program Studi Uji 2');
    }
}
