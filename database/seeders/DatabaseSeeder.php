<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\ContentFormatter;
use App\Support\Showcase\ArticleContent;
use App\Support\Showcase\FacilityContent;
use App\Support\Showcase\LegalServiceContent;
use App\Support\Showcase\NewsContent;
use App\Support\Showcase\ProgramContent;
use App\Support\Showcase\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed akun admin/editor, pengaturan situs, dan contoh konten tiap modul.
     */
    public function run(): void
    {
        [$admin, $editor] = $this->seedUsers();
        $this->seedSettings();
        $this->seedNews($editor);
        $this->seedAnnouncements();
        $this->seedPrograms();
        $this->seedFacilities();
        $this->seedLegalServices();
        $this->seedLegalArticles($editor);
    }

    /**
     * @return array{0: User, 1: User}
     */
    private function seedUsers(): array
    {
        $adminEmail = (string) config('seed.admin_email', 'admin@sthlexora.ac.id');
        $editorEmail = (string) config('seed.editor_email', 'editor@sthlexora.ac.id');

        $adminPassword = config('seed.admin_password');
        $editorPassword = config('seed.editor_password');
        $generated = [];

        if (blank($adminPassword)) {
            $adminPassword = Str::password(20);
            $generated[] = [$adminEmail, $adminPassword];
        }

        if (blank($editorPassword)) {
            $editorPassword = Str::password(20);
            $generated[] = [$editorEmail, $editorPassword];
        }

        $admin = User::query()->updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator STH Lexora',
                'password' => (string) $adminPassword,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $editor = User::query()->updateOrCreate(
            ['email' => $editorEmail],
            [
                'name' => 'Editor STH Lexora',
                'password' => (string) $editorPassword,
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );

        if ($generated !== [] && $this->command !== null && ! app()->runningUnitTests()) {
            $this->command->warn('Password acak akun seeder (hanya ditampilkan sekali; simpan di tempat aman):');

            foreach ($generated as [$email, $password]) {
                $this->command->line("  - {$email} : {$password}");
            }
        }

        if ($this->command !== null && ! app()->runningUnitTests()) {
            $this->command->info("Akun admin: {$adminEmail} | Akun editor: {$editorEmail}");
        }

        return [$admin, $editor];
    }

    private function seedSettings(): void
    {
        Setting::putValue('site', SiteContent::site());
        Setting::putValue('welcome', SiteContent::welcome());
        Setting::putValue('profile', [
            'about' => SiteContent::about(),
            'stats' => SiteContent::stats(),
            'values' => SiteContent::values(),
            'vision' => SiteContent::vision(),
            'missions' => SiteContent::missions(),
            'commitment' => SiteContent::commitment(),
        ]);
        Setting::putValue('home_hero', [
            'eyebrow' => 'Sekolah Tinggi Hukum Lexora',
            'title' => 'Membangun Integritas, Menegakkan Keadilan.',
            'description' => 'Institusi pendidikan tinggi hukum terkemuka di Indonesia yang memadukan tradisi keilmuan hukum klasik, riset konstitusional mutakhir, dan pengabdian masyarakat berstandar internasional.',
            'image' => 'images/perpustakaan-hukum.png',
            'image_alt' => 'Gedung Perpustakaan Hukum dan Ruang Akademik STH Lexora',
        ]);
    }

    private function seedNews(User $author): void
    {
        foreach (NewsContent::news() as $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $author->id,
                    'title' => $item['title'],
                    'category' => $item['category'] ?? null,
                    'excerpt' => $item['excerpt'] ?? null,
                    'lead' => $item['lead'] ?? null,
                    'body' => ContentFormatter::blocksToBody($item['body'] ?? []),
                    'image_path' => $item['image'] ?? null,
                    'image_alt' => $item['image_alt'] ?? null,
                    'caption' => $item['caption'] ?? null,
                    'is_featured' => (bool) ($item['featured'] ?? false),
                    'published_at' => Carbon::parse($item['date_iso'])->setTime(9, 0),
                ]
            );
        }
    }

    private function seedAnnouncements(): void
    {
        foreach (NewsContent::announcements() as $item) {
            Announcement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'] ?? null,
                    'excerpt' => $item['excerpt'] ?? null,
                    'body' => ContentFormatter::blocksToBody($item['body'] ?? []),
                    'image_path' => $item['image'] ?? null,
                    'image_alt' => $item['image_alt'] ?? null,
                    'published_at' => Carbon::parse($item['date_iso'])->setTime(8, 0),
                ]
            );
        }
    }

    private function seedPrograms(): void
    {
        foreach (ProgramContent::programs() as $item) {
            $detail = Arr::except($item, [
                'name', 'slug', 'degree', 'description', 'hero_description', 'image', 'image_alt',
            ]);

            StudyProgram::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'degree' => $item['degree'],
                    'description' => $item['description'],
                    'hero_description' => $item['hero_description'] ?? null,
                    'image_path' => $item['image'] ?? null,
                    'image_alt' => $item['image_alt'] ?? null,
                    'detail' => $detail,
                ]
            );
        }
    }

    private function seedFacilities(): void
    {
        foreach (FacilityContent::facilities() as $item) {
            Facility::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'category' => $item['category'] ?? null,
                    'description' => $item['description'],
                    'image_path' => $item['image'] ?? null,
                    'image_alt' => $item['image_alt'] ?? null,
                    'is_prominent' => (bool) ($item['prominent'] ?? false),
                ]
            );
        }
    }

    private function seedLegalServices(): void
    {
        foreach (LegalServiceContent::services() as $item) {
            $scopeText = '';
            if (! empty($item['scope']['intro'])) {
                $scopeText .= 'Intro: '.$item['scope']['intro']."\n";
            }
            $scopeText .= implode("\n", $item['scope']['items'] ?? []);

            $requirementsText = '';
            if (! empty($item['requirements']['intro'])) {
                $requirementsText .= 'Intro: '.$item['requirements']['intro']."\n";
            }
            $requirementsText .= implode("\n", $item['requirements']['items'] ?? []);

            $scheduleLines = [];
            if (! empty($item['schedule']['note'])) {
                $scheduleLines[] = 'Catatan: '.$item['schedule']['note'];
            }
            foreach (($item['schedule']['items'] ?? []) as $row) {
                $scheduleLines[] = ($row['label'] ?? 'Keterangan').': '.($row['value'] ?? '');
            }

            $contactLines = array_filter([
                $item['contact']['person'] ?? null,
                $item['contact']['phone'] ?? null,
                $item['contact']['email'] ?? null,
            ], fn ($value) => filled($value));

            LegalService::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['title'],
                    'icon' => $item['icon'] ?? 'gavel',
                    'short_description' => $item['short_description'] ?? null,
                    'description' => implode("\n\n", $item['description'] ?? []),
                    'hero_description' => $item['hero_description'] ?? null,
                    'scope' => trim($scopeText) !== '' ? trim($scopeText) : null,
                    'requirements' => trim($requirementsText) !== '' ? trim($requirementsText) : null,
                    'schedule' => implode("\n", $scheduleLines) ?: null,
                    'contact' => implode("\n", $contactLines) ?: null,
                    'notes' => implode("\n", $item['notes'] ?? []) ?: null,
                    'image_path' => $item['image'] ?? null,
                    'image_alt' => $item['image_alt'] ?? null,
                    'is_active' => true,
                ]
            );
        }
    }

    private function seedLegalArticles(User $author): void
    {
        foreach (ArticleContent::articles() as $item) {
            LegalArticle::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $author->id,
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'] ?? null,
                    'lead' => $item['lead'] ?? null,
                    'body' => ContentFormatter::sectionsToBody($item['sections'] ?? []),
                    'image_path' => $item['image'] ?? null,
                    'image_alt' => $item['image_alt'] ?? null,
                    'is_featured' => (bool) ($item['featured'] ?? false),
                    'published_at' => Carbon::parse($item['date_iso'])->setTime(9, 0),
                ]
            );
        }
    }
}
