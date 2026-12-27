<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends AdminController
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['published', 'draft'], true) ? $request->query('status') : null;

        $news = News::query()->with('user')
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    foreach (['title', 'category', 'excerpt'] as $column) {
                        $sub->orWhereLike($column, "%{$q}%");
                    }
                });
            })
            ->when($status === 'published', fn ($query) => $query->whereNotNull('published_at'))
            ->when($status === 'draft', fn ($query) => $query->whereNull('published_at'))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.news.index', [
            'news' => $news,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', [
            'news' => new News(['status' => 'draft']),
            'action' => route('admin.news.store'),
            'method' => 'POST',
        ]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        News::query()->create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'lead' => $data['lead'] ?? null,
            'body' => $data['body'],
            'image_path' => $this->updateImage($request, null, 'news'),
            'image_alt' => $data['image_alt'] ?? null,
            'caption' => $data['caption'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', [
            'news' => $news,
            'action' => route('admin.news.update', $news),
            'method' => 'PUT',
        ]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();

        $news->update([
            'title' => $data['title'],
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'lead' => $data['lead'] ?? null,
            'body' => $data['body'],
            'image_path' => $this->updateImage($request, $news->image_path, 'news'),
            'image_alt' => $data['image_alt'] ?? null,
            'caption' => $data['caption'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        ImageStorage::delete($news->image_path);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
