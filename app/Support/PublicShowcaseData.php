<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\Setting;
use App\Models\StudyProgram;
use App\Support\Showcase\FacilityContent;
use App\Support\Showcase\LegalServiceContent;
use App\Support\Showcase\SiteContent;
use Illuminate\Support\Str;

/**
 * Pintu masuk tunggal data tampilan publik yang kini bersumber dari database.
 *
 * Konten institusional statis pada Showcase\SiteContent hanya dipakai sebagai
 * nilai bawaan (default) apabila setting terkait belum tersedia di database.
 */
class PublicShowcaseData
{
    /**
     * @return array<string, mixed>
     */
    public static function site(): array
    {
        $default = SiteContent::site();
        $stored = Setting::getValue('site', []);
        $stored = is_array($stored) ? $stored : [];
        $site = array_replace($default, $stored);

        if (empty($site['socials']) || ! is_array($site['socials'])) {
            $site['socials'] = $default['socials'];
        }

        $site['phone_href'] = ContentFormatter::phoneHref((string) ($site['phone'] ?? ''));
        $site['email_href'] = 'mailto:'.($site['email'] ?? '');
        $site['legal_email_href'] = 'mailto:'.($site['legal_email'] ?? '');

        return $site;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function navigation(): array
    {
        return SiteContent::navigation();
    }

    /**
     * @return array<string, mixed>
     */
    public static function homeHero(): array
    {
        $default = [
            'eyebrow' => 'Sekolah Tinggi Hukum Lexora',
            'title' => 'Membangun Integritas, Menegakkan Keadilan.',
            'description' => 'Institusi pendidikan tinggi hukum terkemuka di Indonesia yang memadukan tradisi keilmuan hukum klasik, riset konstitusional mutakhir, dan pengabdian masyarakat berstandar internasional.',
            'image' => 'images/perpustakaan-hukum.png',
            'image_alt' => 'Gedung Perpustakaan Hukum dan Ruang Akademik STH Lexora',
        ];

        $stored = Setting::getValue('home_hero', []);
        $hero = array_replace($default, is_array($stored) ? $stored : []);
        $hero['image'] = ImageStorage::url($hero['image'] ?? null, $default['image']);
        $hero['image_alt'] = filled($hero['image_alt'] ?? null) ? $hero['image_alt'] : $default['image_alt'];

        return $hero;
    }

    /**
     * @return array<string, mixed>
     */
    public static function welcome(): array
    {
        $default = SiteContent::welcome();
        $stored = Setting::getValue('welcome', []);
        $welcome = array_replace($default, is_array($stored) ? $stored : []);
        $welcome['image'] = ImageStorage::url($welcome['image'] ?? null, $default['image']);

        return $welcome;
    }

    /**
     * @return array<string, mixed>
     */
    public static function profile(): array
    {
        $default = [
            'about' => SiteContent::about(),
            'stats' => SiteContent::stats(),
            'values' => SiteContent::values(),
            'vision' => SiteContent::vision(),
            'missions' => SiteContent::missions(),
            'commitment' => SiteContent::commitment(),
        ];

        $stored = Setting::getValue('profile', []);
        $profile = array_replace($default, is_array($stored) ? $stored : []);

        $profile['about'] = array_values(is_array($profile['about']) ? $profile['about'] : [$default['about'][0]]);
        $profile['stats'] = array_values(is_array($profile['stats']) ? $profile['stats'] : $default['stats']);
        $profile['values'] = array_values(is_array($profile['values']) ? $profile['values'] : $default['values']);
        $profile['missions'] = array_values(is_array($profile['missions']) ? $profile['missions'] : $default['missions']);
        $profile['commitment'] = array_values(is_array($profile['commitment']) ? $profile['commitment'] : $default['commitment']);

        return $profile;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function programs(): array
    {
        return StudyProgram::query()->orderBy('id')->get()->map(fn (StudyProgram $program): array => self::mapProgram($program))->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function programCards(): array
    {
        return array_map(fn (array $program): array => [
            'slug' => $program['slug'],
            'degree' => $program['degree'],
            'name' => $program['name'],
            'description' => $program['description'],
            'image' => $program['image'],
            'image_alt' => $program['image_alt'],
        ], self::programs());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findProgram(string $slug): ?array
    {
        $program = StudyProgram::query()->where('slug', $slug)->first();

        return $program ? self::mapProgram($program) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function reasons(): array
    {
        $stored = Setting::getValue('reasons', []);

        return is_array($stored) && $stored !== [] ? array_values($stored) : SiteContent::reasons();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function news(): array
    {
        return News::query()->published()->with('user')->orderByDesc('published_at')->orderByDesc('id')->get()
            ->map(fn (News $news): array => self::mapNews($news))->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function latestNews(int $limit = 4, ?string $exceptSlug = null): array
    {
        return News::query()->published()->with('user')
            ->when($exceptSlug !== null, fn ($query) => $query->where('slug', '!=', $exceptSlug))
            ->orderByDesc('published_at')->orderByDesc('id')->limit($limit)->get()
            ->map(fn (News $news): array => self::mapNews($news))->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function featuredNews(): ?array
    {
        $news = News::query()->published()->with('user')
            ->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id')->first();

        return $news ? self::mapNews($news) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function newsArchive(): array
    {
        $featured = self::featuredNews();

        return News::query()->published()->with('user')
            ->when($featured !== null, fn ($query) => $query->whereKeyNot($featured['id']))
            ->orderByDesc('published_at')->orderByDesc('id')->get()
            ->map(fn (News $news): array => self::mapNews($news))->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function announcements(?int $limit = null): array
    {
        return Announcement::query()->published()
            ->orderByDesc('published_at')->orderByDesc('id')
            ->when($limit !== null, fn ($query) => $query->limit($limit))->get()
            ->map(fn (Announcement $announcement): array => self::mapAnnouncement($announcement))->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findNews(string $slug): ?array
    {
        $news = News::query()->published()->with('user')->where('slug', $slug)->first();

        return $news ? self::mapNews($news) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findAnnouncement(string $slug): ?array
    {
        $announcement = Announcement::query()->published()->where('slug', $slug)->first();

        return $announcement ? self::mapAnnouncement($announcement) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function facilities(): array
    {
        return Facility::query()->orderByDesc('is_prominent')->orderBy('id')->get()
            ->map(fn (Facility $facility): array => self::mapFacility($facility))->all();
    }

    /**
     * @return array{src: string, alt: string}
     */
    public static function facilityHero(): array
    {
        return FacilityContent::heroImage();
    }

    /**
     * @return array<int, string>
     */
    public static function facilityIntro(): array
    {
        return FacilityContent::intro();
    }

    /**
     * @return array{src: string, alt: string}
     */
    public static function facilityCultureImage(): array
    {
        return FacilityContent::cultureImage();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function services(): array
    {
        return LegalService::query()->active()->orderBy('id')->get()
            ->map(fn (LegalService $service): array => self::mapService($service))->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function serviceCards(): array
    {
        return array_map(fn (array $service): array => [
            'slug' => $service['slug'],
            'icon' => $service['icon'],
            'title' => $service['title'],
            'short_description' => $service['short_description'],
        ], self::services());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findService(string $slug): ?array
    {
        $service = LegalService::query()->active()->where('slug', $slug)->first();

        return $service ? self::mapService($service) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function otherServices(string $slug): array
    {
        return array_values(array_filter(self::serviceCards(), fn (array $service): bool => $service['slug'] !== $slug));
    }

    /**
     * @return array<int, string>
     */
    public static function legalServiceIntro(): array
    {
        return LegalServiceContent::intro();
    }

    /**
     * @return array{src: string, alt: string}
     */
    public static function legalServiceHero(): array
    {
        return LegalServiceContent::heroImage();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function accessSteps(): array
    {
        $stored = Setting::getValue('access_steps', []);

        return is_array($stored) && $stored !== [] ? array_values($stored) : SiteContent::accessSteps();
    }

    public static function legalDisclaimer(): string
    {
        $stored = Setting::getValue('legal_disclaimer');

        return is_string($stored) && $stored !== '' ? $stored : SiteContent::legalDisclaimer();
    }

    public static function articleDisclaimer(): string
    {
        $stored = Setting::getValue('article_disclaimer');

        return is_string($stored) && $stored !== '' ? $stored : SiteContent::articleDisclaimer();
    }

    /**
     * @return array<int, string>
     */
    public static function articleCategories(): array
    {
        $categories = LegalArticle::query()->published()->whereNotNull('category')
            ->orderBy('id')->pluck('category')->filter()->unique()->values()->all();

        return array_values(array_unique(array_merge(['Semua Kategori'], $categories)));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function articles(): array
    {
        return LegalArticle::query()->published()->with('user')->orderByDesc('published_at')->orderByDesc('id')->get()
            ->map(fn (LegalArticle $article): array => self::mapArticle($article))->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function featuredArticle(): ?array
    {
        $article = LegalArticle::query()->published()->with('user')
            ->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id')->first();

        return $article ? self::mapArticle($article) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function articleDirectory(): array
    {
        $featured = self::featuredArticle();

        return LegalArticle::query()->published()->with('user')
            ->when($featured !== null, fn ($query) => $query->whereKeyNot($featured['id']))
            ->orderByDesc('published_at')->orderByDesc('id')->get()
            ->map(fn (LegalArticle $article): array => self::mapArticle($article))->all();
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findArticle(string $slug): ?array
    {
        $article = LegalArticle::query()->published()->with('user')->where('slug', $slug)->first();

        return $article ? self::mapArticle($article) : null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function relatedArticles(string $slug, string $category, int $limit = 3): array
    {
        return LegalArticle::query()->published()->with('user')
            ->where('slug', '!=', $slug)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$category])
            ->orderByDesc('published_at')->orderByDesc('id')->limit($limit)->get()
            ->map(fn (LegalArticle $article): array => self::mapArticle($article))->all();
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapNews(News $news): array
    {
        $date = ContentFormatter::dateParts($news->published_at);
        $excerpt = ContentFormatter::excerpt($news->excerpt, $news->body, 180);
        $lead = filled($news->lead) ? trim((string) $news->lead) : $excerpt;

        return [
            'id' => $news->id,
            'slug' => $news->slug,
            'title' => $news->title,
            'category' => filled($news->category) ? $news->category : 'Berita Kampus',
            'excerpt' => $excerpt,
            'lead' => $lead,
            'date' => $date['date'],
            'date_short' => $date['date_short'],
            'date_iso' => $date['date_iso'],
            'author' => $news->user?->name ?? 'Redaksi STH Lexora',
            'image' => ImageStorage::url($news->image_path, 'images/diskusi-senat.png'),
            'image_alt' => filled($news->image_alt) ? $news->image_alt : $news->title,
            'caption' => filled($news->caption) ? $news->caption : (filled($news->image_alt) ? $news->image_alt : $news->title),
            'featured' => (bool) $news->is_featured,
            'body' => ContentFormatter::bodyToBlocks($news->body),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapAnnouncement(Announcement $announcement): array
    {
        $date = ContentFormatter::dateParts($announcement->published_at);
        $excerpt = ContentFormatter::excerpt($announcement->excerpt, $announcement->body, 180);

        return [
            'id' => $announcement->id,
            'slug' => $announcement->slug,
            'title' => $announcement->title,
            'category' => filled($announcement->category) ? $announcement->category : 'Pengumuman',
            'excerpt' => $excerpt,
            'day' => $date['day'],
            'month_year' => $date['month_year'],
            'date' => $date['date'],
            'date_short' => $date['date_short'],
            'date_iso' => $date['date_iso'],
            'is_new' => $announcement->published_at !== null && $announcement->published_at->gte(now()->subDays(5)),
            'image' => ImageStorage::url($announcement->image_path),
            'image_alt' => filled($announcement->image_alt) ? $announcement->image_alt : $announcement->title,
            'body' => ContentFormatter::bodyToBlocks($announcement->body),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapProgram(StudyProgram $program): array
    {
        $detail = is_array($program->detail) ? $program->detail : [];
        $heroDescription = filled($program->hero_description) ? $program->hero_description : $program->description;

        $base = [
            'id' => $program->id,
            'slug' => $program->slug,
            'eyebrow' => filled($detail['eyebrow'] ?? null) ? $detail['eyebrow'] : 'Program Studi',
            'degree' => $program->degree,
            'name' => $program->name,
            'degree_full' => filled($detail['degree_full'] ?? null) ? $detail['degree_full'] : $program->degree,
            'description' => $program->description,
            'hero_description' => $heroDescription,
            'image' => ImageStorage::url($program->image_path, 'images/moot-court.png'),
            'image_alt' => filled($program->image_alt) ? $program->image_alt : 'Suasana akademik '.$program->name.' STH Lexora',
            'overview_title' => filled($detail['overview_title'] ?? null) ? $detail['overview_title'] : 'Tentang Program Studi',
            'about' => ! empty($detail['about']) && is_array($detail['about']) ? array_values($detail['about']) : [$program->description],
            'facts' => ! empty($detail['facts']) && is_array($detail['facts']) ? array_values($detail['facts']) : [
                ['label' => 'Jenjang', 'value' => $program->degree],
                ['label' => 'Gelar', 'value' => $program->degree],
            ],
            'fields_title' => filled($detail['fields_title'] ?? null) ? $detail['fields_title'] : 'Bidang Pembelajaran',
            'fields_intro' => (string) ($detail['fields_intro'] ?? ''),
            'fields' => ! empty($detail['fields']) && is_array($detail['fields']) ? array_values($detail['fields']) : [],
            'competencies_title' => filled($detail['competencies_title'] ?? null) ? $detail['competencies_title'] : 'Kompetensi Lulusan',
            'competencies_intro' => (string) ($detail['competencies_intro'] ?? ''),
            'competencies' => ! empty($detail['competencies']) && is_array($detail['competencies']) ? array_values($detail['competencies']) : [],
            'careers_title' => filled($detail['careers_title'] ?? null) ? $detail['careers_title'] : 'Prospek Karier',
            'careers_intro' => (string) ($detail['careers_intro'] ?? ''),
            'careers' => ! empty($detail['careers']) && is_array($detail['careers']) ? array_values($detail['careers']) : [],
        ];

        return array_replace($detail, $base);
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapFacility(Facility $facility): array
    {
        return [
            'id' => $facility->id,
            'slug' => $facility->slug,
            'category' => filled($facility->category) ? $facility->category : 'Fasilitas Kampus',
            'name' => $facility->name,
            'description' => $facility->description,
            'image' => ImageStorage::url($facility->image_path, 'images/kampus-utama.png'),
            'image_alt' => filled($facility->image_alt) ? $facility->image_alt : $facility->name.' STH Lexora',
            'prominent' => (bool) $facility->is_prominent,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapService(LegalService $service): array
    {
        $paragraphs = ContentFormatter::paragraphs($service->description);
        $firstParagraph = $paragraphs[0] ?? $service->description;
        $shortDescription = filled($service->short_description) ? $service->short_description : Str::limit($firstParagraph, 170);
        $heroDescription = filled($service->hero_description) ? $service->hero_description : $shortDescription;

        $scope = ContentFormatter::introItems($service->scope, 'Ruang Lingkup Layanan', 'Cakupan layanan yang dapat diberikan antara lain:');
        $requirements = ContentFormatter::introItems($service->requirements, 'Persyaratan', 'Dokumen yang perlu disiapkan pemohon:');
        $schedule = ContentFormatter::schedule($service->schedule, 'Jadwal Layanan');
        $contact = ContentFormatter::contact($service->contact);

        return [
            'id' => $service->id,
            'slug' => $service->slug,
            'icon' => filled($service->icon) ? $service->icon : 'gavel',
            'title' => $service->name,
            'short_description' => $shortDescription,
            'hero_description' => $heroDescription,
            'image' => ImageStorage::url($service->image_path, 'images/penyuluhan-hukum.png'),
            'image_alt' => filled($service->image_alt) ? $service->image_alt : $service->name.' STH Lexora',
            'description' => $paragraphs !== [] ? $paragraphs : [''],
            'scope' => $scope,
            'requirements' => $requirements,
            'schedule' => $schedule,
            'contact' => $contact,
            'notes' => ContentFormatter::lines($service->notes),
            'is_active' => (bool) $service->is_active,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function mapArticle(LegalArticle $article): array
    {
        $date = ContentFormatter::dateParts($article->published_at);
        $excerpt = ContentFormatter::excerpt($article->excerpt, $article->body, 180);
        $lead = filled($article->lead) ? trim((string) $article->lead) : $excerpt;
        $author = $article->user?->name ?? 'Redaksi STH Lexora';
        $authorRole = $article->user
            ? ($article->user->isAdmin() ? 'Administrator STH Lexora' : 'Editor STH Lexora')
            : 'Redaksi STH Lexora';

        return [
            'id' => $article->id,
            'slug' => $article->slug,
            'category' => filled($article->category) ? $article->category : 'Hukum Umum',
            'title' => $article->title,
            'excerpt' => $excerpt,
            'lead' => $lead,
            'date' => $date['date'],
            'date_short' => $date['date_short'],
            'date_iso' => $date['date_iso'],
            'author' => $author,
            'author_role' => $authorRole,
            'author_initials' => ContentFormatter::initials($author),
            'reading_time' => ContentFormatter::readingTime($article->body),
            'image' => ImageStorage::url($article->image_path, 'images/perpustakaan-hukum.png'),
            'image_alt' => filled($article->image_alt) ? $article->image_alt : $article->title,
            'featured' => (bool) $article->is_featured,
            'sections' => ContentFormatter::bodyToSections($article->body, 'Pembahasan'),
        ];
    }
}
