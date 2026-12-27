<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\LegalArticleRequest;
use App\Models\LegalArticle;
use App\Models\User;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LegalArticleController extends AdminController
{
    /**
     * Kategori bawaan yang disarankan pada formulir dan filter.
     *
     * @var array<int, string>
     */
    public const DEFAULT_CATEGORIES = [
        'Hukum Pidana',
        'Hukum Perdata',
        'Hukum Tata Negara',
        'Hukum Bisnis',
        'Hukum Internasional',
    ];

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['published', 'draft'], true) ? $request->query('status') : null;
        $category = trim((string) $request->query('category', ''));

        $articles = LegalArticle::query()->with('user')
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    foreach (['title', 'excerpt', 'body', 'category'] as $column) {
                        $sub->orWhereLike($column, "%{$q}%");
                    }
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status === 'published', fn ($query) => $query->whereNotNull('published_at'))
            ->when($status === 'draft', fn ($query) => $query->whereNull('published_at'))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.legal-articles.index', [
            'articles' => $articles,
            'q' => $q,
            'status' => $status,
            'category' => $category,
            'categories' => $this->categories(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.legal-articles.form', [
            'article' => new LegalArticle(['user_id' => $request->user()->id, 'status' => 'draft']),
            'authors' => $this->authors(),
            'categories' => $this->categories(),
            'action' => route('admin.legal-articles.store'),
            'method' => 'POST',
        ]);
    }

    public function store(LegalArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $authorId = $user->isAdmin() && filled($data['user_id'] ?? null)
            ? (int) $data['user_id']
            : $user->id;

        LegalArticle::query()->create([
            'user_id' => $authorId,
            'title' => $data['title'],
            'category' => $data['category'],
            'excerpt' => $data['excerpt'] ?? null,
            'lead' => $data['lead'] ?? null,
            'body' => $data['body'],
            'image_path' => $this->updateImage($request, null, 'legal-articles'),
            'image_alt' => $data['image_alt'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        return redirect()->route('admin.legal-articles.index')->with('success', 'Artikel hukum berhasil ditambahkan.');
    }

    public function edit(Request $request, LegalArticle $legalArticle): View
    {
        return view('admin.legal-articles.form', [
            'article' => $legalArticle,
            'authors' => $this->authors(),
            'categories' => $this->categories(),
            'action' => route('admin.legal-articles.update', $legalArticle),
            'method' => 'PUT',
        ]);
    }

    public function update(LegalArticleRequest $request, LegalArticle $legalArticle): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $authorId = $user->isAdmin() && filled($data['user_id'] ?? null)
            ? (int) $data['user_id']
            : $legalArticle->user_id;

        $legalArticle->update([
            'user_id' => $authorId,
            'title' => $data['title'],
            'category' => $data['category'],
            'excerpt' => $data['excerpt'] ?? null,
            'lead' => $data['lead'] ?? null,
            'body' => $data['body'],
            'image_path' => $this->updateImage($request, $legalArticle->image_path, 'legal-articles'),
            'image_alt' => $data['image_alt'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        return redirect()->route('admin.legal-articles.index')->with('success', 'Artikel hukum berhasil diperbarui.');
    }

    public function destroy(LegalArticle $legalArticle): RedirectResponse
    {
        ImageStorage::delete($legalArticle->image_path);
        $legalArticle->delete();

        return redirect()->route('admin.legal-articles.index')->with('success', 'Artikel hukum berhasil dihapus.');
    }

    /**
     * @return array<int, string>
     */
    private function categories(): array
    {
        $stored = LegalArticle::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category')->all();

        return array_values(array_unique(array_merge(self::DEFAULT_CATEGORIES, $stored)));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, User>
     */
    private function authors()
    {
        return User::query()->orderBy('name')->get();
    }
}
