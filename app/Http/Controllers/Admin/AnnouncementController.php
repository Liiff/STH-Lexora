<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends AdminController
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['published', 'draft'], true) ? $request->query('status') : null;

        $announcements = Announcement::query()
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

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', [
            'announcement' => new Announcement,
            'action' => route('admin.announcements.store'),
            'method' => 'POST',
        ]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Announcement::query()->create([
            'title' => $data['title'],
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'image_path' => $this->updateImage($request, null, 'announcements'),
            'image_alt' => $data['image_alt'] ?? null,
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', [
            'announcement' => $announcement,
            'action' => route('admin.announcements.update', $announcement),
            'method' => 'PUT',
        ]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();

        $announcement->update([
            'title' => $data['title'],
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'image_path' => $this->updateImage($request, $announcement->image_path, 'announcements'),
            'image_alt' => $data['image_alt'] ?? null,
            'published_at' => $this->resolvePublishedAt($request),
        ]);

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        ImageStorage::delete($announcement->image_path);
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
