<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\ContentFormatter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardController extends AdminController
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $counts = [
            ['key' => 'news', 'label' => 'Berita', 'count' => News::query()->count(), 'published' => News::query()->published()->count(), 'icon' => 'newspaper', 'tone' => 'primary', 'route' => route('admin.news.index')],
            ['key' => 'announcements', 'label' => 'Pengumuman', 'count' => Announcement::query()->count(), 'published' => Announcement::query()->published()->count(), 'icon' => 'campaign', 'tone' => 'gold', 'route' => route('admin.announcements.index')],
            ['key' => 'study-programs', 'label' => 'Program Studi', 'count' => StudyProgram::query()->count(), 'published' => null, 'icon' => 'school', 'tone' => 'primary', 'route' => $isAdmin ? route('admin.study-programs.index') : null],
            ['key' => 'facilities', 'label' => 'Fasilitas', 'count' => Facility::query()->count(), 'published' => null, 'icon' => 'apartment', 'tone' => 'gold', 'route' => $isAdmin ? route('admin.facilities.index') : null],
            ['key' => 'legal-services', 'label' => 'Layanan Bantuan Hukum', 'count' => LegalService::query()->count(), 'published' => LegalService::query()->active()->count(), 'icon' => 'balance', 'tone' => 'primary', 'route' => $isAdmin ? route('admin.legal-services.index') : null],
            ['key' => 'legal-articles', 'label' => 'Artikel Hukum', 'count' => LegalArticle::query()->count(), 'published' => LegalArticle::query()->published()->count(), 'icon' => 'menu_book', 'tone' => 'gold', 'route' => route('admin.legal-articles.index')],
        ];

        $recent = $this->recentContent($isAdmin);

        return view('admin.dashboard', [
            'counts' => $counts,
            'recent' => $recent->take(6)->values(),
            'activities' => $this->activities($recent->take(4)),
            'totalUsers' => $isAdmin ? User::query()->count() : null,
        ]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function recentContent(bool $isAdmin): Collection
    {
        $items = collect();

        News::query()->with('user')->latest('updated_at')->limit(5)->get()->each(function (News $news) use ($items): void {
            $items->push([
                'title' => $news->title,
                'module' => 'Berita',
                'module_key' => 'news',
                'status' => $news->isPublished() ? 'Terbit' : 'Draf',
                'tone' => $news->isPublished() ? 'published' : 'draft',
                'date' => ContentFormatter::dateParts($news->updated_at)['date_short'],
                'edit_url' => route('admin.news.edit', $news),
                'icon' => 'newspaper',
                'actor' => $news->user?->name ?? 'Redaksi',
                'created' => $news->created_at?->equalTo($news->updated_at) ?? false,
                'timestamp' => $news->updated_at ?? $news->created_at,
            ]);
        });

        Announcement::query()->latest('updated_at')->limit(5)->get()->each(function (Announcement $announcement) use ($items): void {
            $items->push([
                'title' => $announcement->title,
                'module' => 'Pengumuman',
                'module_key' => 'announcements',
                'status' => $announcement->isPublished() ? 'Terbit' : 'Draf',
                'tone' => $announcement->isPublished() ? 'published' : 'draft',
                'date' => ContentFormatter::dateParts($announcement->updated_at)['date_short'],
                'edit_url' => route('admin.announcements.edit', $announcement),
                'icon' => 'campaign',
                'actor' => 'Sekretariat Akademik',
                'created' => $announcement->created_at?->equalTo($announcement->updated_at) ?? false,
                'timestamp' => $announcement->updated_at ?? $announcement->created_at,
            ]);
        });

        LegalArticle::query()->with('user')->latest('updated_at')->limit(5)->get()->each(function (LegalArticle $article) use ($items): void {
            $items->push([
                'title' => $article->title,
                'module' => 'Artikel Hukum',
                'module_key' => 'legal-articles',
                'status' => $article->isPublished() ? 'Terbit' : 'Draf',
                'tone' => $article->isPublished() ? 'published' : 'draft',
                'date' => ContentFormatter::dateParts($article->updated_at)['date_short'],
                'edit_url' => route('admin.legal-articles.edit', $article),
                'icon' => 'menu_book',
                'actor' => $article->user?->name ?? 'Redaksi',
                'created' => $article->created_at?->equalTo($article->updated_at) ?? false,
                'timestamp' => $article->updated_at ?? $article->created_at,
            ]);
        });

        if ($isAdmin) {
            LegalService::query()->latest('updated_at')->limit(5)->get()->each(function (LegalService $service) use ($items): void {
                $items->push([
                    'title' => $service->name,
                    'module' => 'Layanan Bantuan Hukum',
                    'module_key' => 'legal-services',
                    'status' => $service->is_active ? 'Aktif' : 'Nonaktif',
                    'tone' => $service->is_active ? 'active' : 'draft',
                    'date' => ContentFormatter::dateParts($service->updated_at)['date_short'],
                    'edit_url' => route('admin.legal-services.edit', $service),
                    'icon' => 'balance',
                    'actor' => 'Administrator',
                    'created' => $service->created_at?->equalTo($service->updated_at) ?? false,
                    'timestamp' => $service->updated_at ?? $service->created_at,
                ]);
            });
        }

        return $items->sortByDesc(fn (array $item) => $item['timestamp']?->getTimestamp() ?? 0)->values();
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function activities(Collection $items): array
    {
        return $items->map(function (array $item): array {
            $timestamp = $item['timestamp'] instanceof Carbon ? $item['timestamp'] : null;
            $verb = $item['created'] ? 'menambahkan' : 'memperbarui';
            $module = Str::lower($item['module']);

            return [
                'icon' => $item['icon'],
                'text' => "{$item['actor']} {$verb} {$module} “{$item['title']}”.",
                'time' => $timestamp?->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i').' WIB',
            ];
        })->values()->all();
    }
}
