<?php

namespace App\Http\Controllers;

use App\Support\PublicShowcaseData;
use Illuminate\Contracts\View\View;

/**
 * Controller halaman publik.
 *
 * Seluruh data bersumber dari database melalui App\Support\PublicShowcaseData;
 * hanya konten terbit/aktif yang ditampilkan dan detail draf mengembalikan 404.
 */
class PublicPageController extends Controller
{
    public function home(): View
    {
        $featuredNews = PublicShowcaseData::featuredNews();
        $allNews = PublicShowcaseData::news();

        if ($featuredNews === null && $allNews !== []) {
            $featuredNews = $allNews[0];
            $supportingNews = array_slice($allNews, 1, 2);
        } else {
            $supportingNews = $featuredNews !== null
                ? array_slice(PublicShowcaseData::latestNews(4, $featuredNews['slug']), 0, 2)
                : [];
        }

        return view('public.home', [
            'featuredNews' => $featuredNews,
            'supportingNews' => $supportingNews,
            'announcements' => PublicShowcaseData::announcements(),
            'services' => PublicShowcaseData::serviceCards(),
            'articles' => array_slice(PublicShowcaseData::articles(), 0, 3),
        ]);
    }

    public function profile(): View
    {
        return view('public.profil', [
            'profile' => PublicShowcaseData::profile(),
        ]);
    }

    public function newsIndex(): View
    {
        return view('public.berita.index', [
            'featured' => PublicShowcaseData::featuredNews(),
            'news' => PublicShowcaseData::newsArchive(),
            'announcements' => PublicShowcaseData::announcements(),
        ]);
    }

    public function newsShow(string $slug): View
    {
        $news = PublicShowcaseData::findNews($slug);
        $announcement = $news === null ? PublicShowcaseData::findAnnouncement($slug) : null;

        abort_if($news === null && $announcement === null, 404);

        return view('public.berita.show', [
            'news' => $news,
            'announcement' => $announcement,
            'latest' => PublicShowcaseData::latestNews(4, $slug),
            'related' => array_slice(
                array_values(array_filter(
                    PublicShowcaseData::news(),
                    fn (array $item): bool => $item['slug'] !== $slug
                )),
                0,
                3
            ),
        ]);
    }

    public function programIndex(): View
    {
        return view('public.program-studi.index', [
            'programs' => PublicShowcaseData::programCards(),
            'reasons' => PublicShowcaseData::reasons(),
        ]);
    }

    public function programShow(string $slug): View
    {
        $program = PublicShowcaseData::findProgram($slug);

        abort_if($program === null, 404);

        return view('public.program-studi.show', [
            'program' => $program,
        ]);
    }

    public function facilities(): View
    {
        return view('public.fasilitas', [
            'hero' => PublicShowcaseData::facilityHero(),
            'intro' => PublicShowcaseData::facilityIntro(),
            'prominent' => array_values(array_filter(PublicShowcaseData::facilities(), fn (array $item): bool => $item['prominent'])),
            'supporting' => array_values(array_filter(PublicShowcaseData::facilities(), fn (array $item): bool => ! $item['prominent'])),
            'cultureImage' => PublicShowcaseData::facilityCultureImage(),
        ]);
    }

    public function legalServiceIndex(): View
    {
        return view('public.layanan-bantuan-hukum.index', [
            'hero' => PublicShowcaseData::legalServiceHero(),
            'intro' => PublicShowcaseData::legalServiceIntro(),
            'services' => PublicShowcaseData::serviceCards(),
            'steps' => PublicShowcaseData::accessSteps(),
        ]);
    }

    public function legalServiceShow(string $slug): View
    {
        $service = PublicShowcaseData::findService($slug);

        abort_if($service === null, 404);

        return view('public.layanan-bantuan-hukum.show', [
            'service' => $service,
            'steps' => PublicShowcaseData::accessSteps(),
            'others' => PublicShowcaseData::otherServices($slug),
        ]);
    }

    public function articleIndex(): View
    {
        return view('public.artikel-hukum.index', [
            'featured' => PublicShowcaseData::featuredArticle(),
            'articles' => PublicShowcaseData::articleDirectory(),
            'categories' => PublicShowcaseData::articleCategories(),
        ]);
    }

    public function articleShow(string $slug): View
    {
        $article = PublicShowcaseData::findArticle($slug);

        abort_if($article === null, 404);

        return view('public.artikel-hukum.show', [
            'article' => $article,
            'related' => PublicShowcaseData::relatedArticles($slug, $article['category'], 3),
        ]);
    }
}
