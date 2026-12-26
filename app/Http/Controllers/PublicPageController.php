<?php

namespace App\Http\Controllers;

use App\Support\PublicShowcaseData;
use Illuminate\Contracts\View\View;

/**
 * Controller halaman publik (tahap frontend dengan data dummy statis).
 *
 * Seluruh data berasal dari App\Support\PublicShowcaseData. Pada tahap backend,
 * sumber data di lapisan tersebut akan diganti dengan query ke database.
 */
class PublicPageController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'featuredNews' => PublicShowcaseData::featuredNews(),
            'supportingNews' => array_slice(PublicShowcaseData::latestNews(3, PublicShowcaseData::featuredNews()['slug']), 0, 2),
            'announcements' => PublicShowcaseData::announcements(),
            'services' => PublicShowcaseData::serviceCards(),
            'articles' => array_slice(PublicShowcaseData::articleDirectory(), 0, 3),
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
