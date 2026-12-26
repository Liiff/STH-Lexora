<?php

namespace App\Support;

use App\Support\Showcase\ArticleContent;
use App\Support\Showcase\FacilityContent;
use App\Support\Showcase\LegalServiceContent;
use App\Support\Showcase\NewsContent;
use App\Support\Showcase\ProgramContent;
use App\Support\Showcase\SiteContent;

/**
 * Pintu masuk tunggal data tampilan publik (dummy) untuk tahap frontend.
 * Halaman Blade hanya mengonsumsi kelas ini sehingga penggantian ke query
 * database pada tahap backend cukup dilakukan di lapisan ini.
 */
class PublicShowcaseData
{
    public static function site(): array
    {
        return SiteContent::site();
    }

    public static function navigation(): array
    {
        return SiteContent::navigation();
    }

    public static function welcome(): array
    {
        return SiteContent::welcome();
    }

    public static function profile(): array
    {
        return [
            'about' => SiteContent::about(),
            'stats' => SiteContent::stats(),
            'values' => SiteContent::values(),
            'vision' => SiteContent::vision(),
            'missions' => SiteContent::missions(),
            'commitment' => SiteContent::commitment(),
        ];
    }

    public static function programs(): array
    {
        return ProgramContent::programs();
    }

    public static function programCards(): array
    {
        return ProgramContent::indexCards();
    }

    public static function findProgram(string $slug): ?array
    {
        return ProgramContent::find($slug);
    }

    public static function reasons(): array
    {
        return SiteContent::reasons();
    }

    public static function news(): array
    {
        return NewsContent::news();
    }

    public static function latestNews(int $limit = 4, ?string $exceptSlug = null): array
    {
        return NewsContent::latest($limit, $exceptSlug);
    }

    public static function featuredNews(): array
    {
        return NewsContent::featured();
    }

    public static function newsArchive(): array
    {
        return NewsContent::archive();
    }

    public static function announcements(): array
    {
        return NewsContent::announcements();
    }

    public static function findNews(string $slug): ?array
    {
        return NewsContent::findNews($slug);
    }

    public static function findAnnouncement(string $slug): ?array
    {
        return NewsContent::findAnnouncement($slug);
    }

    public static function facilities(): array
    {
        return FacilityContent::facilities();
    }

    public static function facilityHero(): array
    {
        return FacilityContent::heroImage();
    }

    public static function facilityIntro(): array
    {
        return FacilityContent::intro();
    }

    public static function facilityCultureImage(): array
    {
        return FacilityContent::cultureImage();
    }

    public static function services(): array
    {
        return LegalServiceContent::services();
    }

    public static function serviceCards(): array
    {
        return LegalServiceContent::indexCards();
    }

    public static function findService(string $slug): ?array
    {
        return LegalServiceContent::find($slug);
    }

    public static function otherServices(string $slug): array
    {
        return LegalServiceContent::others($slug);
    }

    public static function legalServiceIntro(): array
    {
        return LegalServiceContent::intro();
    }

    public static function legalServiceHero(): array
    {
        return LegalServiceContent::heroImage();
    }

    public static function accessSteps(): array
    {
        return SiteContent::accessSteps();
    }

    public static function legalDisclaimer(): string
    {
        return SiteContent::legalDisclaimer();
    }

    public static function articleDisclaimer(): string
    {
        return SiteContent::articleDisclaimer();
    }

    public static function articleCategories(): array
    {
        return ArticleContent::categories();
    }

    public static function articles(): array
    {
        return ArticleContent::articles();
    }

    public static function articleDirectory(): array
    {
        return ArticleContent::directory();
    }

    public static function featuredArticle(): array
    {
        return ArticleContent::featured();
    }

    public static function findArticle(string $slug): ?array
    {
        return ArticleContent::find($slug);
    }

    public static function relatedArticles(string $slug, string $category, int $limit = 3): array
    {
        return ArticleContent::related($slug, $category, $limit);
    }
}
