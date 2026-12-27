<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends AdminController
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = in_array($request->query('type'), ['prominent', 'supporting'], true) ? $request->query('type') : null;

        $facilities = Facility::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('category', "%{$q}%")
                        ->orWhereLike('description', "%{$q}%");
                });
            })
            ->when($type === 'prominent', fn ($query) => $query->where('is_prominent', true))
            ->when($type === 'supporting', fn ($query) => $query->where('is_prominent', false))
            ->orderByDesc('is_prominent')
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'q' => $q,
            'type' => $type,
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', [
            'facility' => new Facility,
            'action' => route('admin.facilities.store'),
            'method' => 'POST',
        ]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Facility::query()->create([
            'name' => $data['name'],
            'category' => $data['category'] ?? null,
            'description' => $data['description'],
            'image_path' => $this->updateImage($request, null, 'facilities'),
            'image_alt' => $data['image_alt'] ?? null,
            'is_prominent' => $request->boolean('is_prominent'),
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', [
            'facility' => $facility,
            'action' => route('admin.facilities.update', $facility),
            'method' => 'PUT',
        ]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        $facility->update([
            'name' => $data['name'],
            'category' => $data['category'] ?? null,
            'description' => $data['description'],
            'image_path' => $this->updateImage($request, $facility->image_path, 'facilities'),
            'image_alt' => $data['image_alt'] ?? null,
            'is_prominent' => $request->boolean('is_prominent'),
        ]);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        ImageStorage::delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
