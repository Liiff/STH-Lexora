<?php

namespace Tests\Feature\Admin;

use App\Models\LegalArticle;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_user_with_hashed_password(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru STH Lexora',
            'email' => 'editor.baru@example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'RahasiaSekali123',
            'password_confirmation' => 'RahasiaSekali123',
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');

        $created = User::query()->where('email', 'editor.baru@example.test')->firstOrFail();

        $this->assertSame('Editor Baru STH Lexora', $created->name);
        $this->assertSame(User::ROLE_EDITOR, $created->role);
        $this->assertNotSame('RahasiaSekali123', $created->password);
        $this->assertTrue(Hash::check('RahasiaSekali123', $created->password));

        // Akun baru dapat langsung dipakai masuk ke dashboard.
        auth()->logout();
        $this->post(route('admin.login.store'), [
            'email' => 'editor.baru@example.test',
            'password' => 'RahasiaSekali123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($created);
    }

    public function test_user_validation_rejects_invalid_payload(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = User::factory()->editor()->create(['email' => 'sudah.ada@example.test']);

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => '',
                'email' => $existing->email,
                'role' => 'superadmin',
                'password' => 'pendek',
                'password_confirmation' => 'berbeda',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['name', 'email', 'role', 'password']);

        $this->assertDatabaseCount('users', 2);
    }

    public function test_admin_can_update_user_without_and_with_new_password(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create([
            'name' => 'Nama Lama Editor',
            'email' => 'editor.lama@example.test',
        ]);

        $this->actingAs($admin)->put(route('admin.users.update', $editor), [
            'name' => 'Nama Baru Editor',
            'email' => 'editor.lama@example.test',
            'role' => User::ROLE_ADMIN,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');

        $editor->refresh();
        $this->assertSame('Nama Baru Editor', $editor->name);
        $this->assertSame(User::ROLE_ADMIN, $editor->role);
        $this->assertTrue(Hash::check('password', $editor->password));

        $this->actingAs($admin)->put(route('admin.users.update', $editor), [
            'name' => 'Nama Baru Editor',
            'email' => 'editor.lama@example.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'PasswordBaru123',
            'password_confirmation' => 'PasswordBaru123',
        ])->assertRedirect(route('admin.users.index'))->assertSessionHas('success');

        $editor->refresh();
        $this->assertFalse(Hash::check('password', $editor->password));
        $this->assertTrue(Hash::check('PasswordBaru123', $editor->password));
    }

    public function test_admin_cannot_demote_or_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => User::ROLE_EDITOR,
            ])
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHasErrors('role');

        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_user_who_still_owns_content_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $news = News::query()->create([
            'user_id' => $editor->id,
            'title' => 'Berita Milik Editor',
            'body' => 'Isi berita.',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $editor->id]);

        $article = LegalArticle::query()->create([
            'user_id' => $editor->id,
            'title' => 'Artikel Milik Editor',
            'category' => 'Hukum Perdata',
            'body' => 'Isi artikel.',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $editor->id]);

        // Setelah konten dipindahkan/dihapus, akun dapat dihapus.
        $news->update(['user_id' => $admin->id]);
        $article->update(['user_id' => $admin->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }

    public function test_user_index_supports_search_and_role_filter(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama', 'email' => 'admin.utama@example.test']);
        User::factory()->admin()->create(['name' => 'Siti Administrator', 'email' => 'siti.admin@example.test']);
        User::factory()->editor()->create(['name' => 'Budi Editor', 'email' => 'budi.editor@example.test']);

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'Budi']))
            ->assertOk()
            ->assertSee('Budi Editor')
            ->assertDontSee('Siti Administrator');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['role' => 'admin']))
            ->assertOk()
            ->assertSee('Siti Administrator')
            ->assertDontSee('Budi Editor');

        $this->actingAs($admin)
            ->get(route('admin.users.index', ['q' => 'tidak-ada-yang-cocok']))
            ->assertOk()
            ->assertSee('Tidak ada pengguna yang sesuai pencarian atau filter.');
    }
}
