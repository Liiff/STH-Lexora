<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\LegalServiceRequest;
use App\Models\LegalService;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LegalServiceController extends AdminController
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['active', 'inactive'], true) ? $request->query('status') : null;

        $services = LegalService::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('short_description', "%{$q}%");
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.legal-services.index', [
            'services' => $services,
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.legal-services.form', [
            'service' => new LegalService(['is_active' => true, 'icon' => 'gavel']),
            'action' => route('admin.legal-services.store'),
            'method' => 'POST',
        ]);
    }

    public function store(LegalServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        LegalService::query()->create([
            'name' => $data['name'],
            'icon' => filled($data['icon'] ?? null) ? $data['icon'] : 'gavel',
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'],
            'hero_description' => $data['hero_description'] ?? null,
            'scope' => $data['scope'] ?? null,
            'requirements' => $data['requirements'] ?? null,
            'schedule' => $data['schedule'] ?? null,
            'contact' => $data['contact'] ?? null,
            'notes' => $data['notes'] ?? null,
            'image_path' => $this->updateImage($request, null, 'legal-services'),
            'image_alt' => $data['image_alt'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.legal-services.index')->with('success', 'Layanan bantuan hukum berhasil ditambahkan.');
    }

    public function edit(LegalService $legalService): View
    {
        return view('admin.legal-services.form', [
            'service' => $legalService,
            'action' => route('admin.legal-services.update', $legalService),
            'method' => 'PUT',
        ]);
    }

    public function update(LegalServiceRequest $request, LegalService $legalService): RedirectResponse
    {
        $data = $request->validated();

        $legalService->update([
            'name' => $data['name'],
            'icon' => filled($data['icon'] ?? null) ? $data['icon'] : 'gavel',
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'],
            'hero_description' => $data['hero_description'] ?? null,
            'scope' => $data['scope'] ?? null,
            'requirements' => $data['requirements'] ?? null,
            'schedule' => $data['schedule'] ?? null,
            'contact' => $data['contact'] ?? null,
            'notes' => $data['notes'] ?? null,
            'image_path' => $this->updateImage($request, $legalService->image_path, 'legal-services'),
            'image_alt' => $data['image_alt'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.legal-services.index')->with('success', 'Layanan bantuan hukum berhasil diperbarui.');
    }

    public function destroy(LegalService $legalService): RedirectResponse
    {
        ImageStorage::delete($legalService->image_path);
        $legalService->delete();

        return redirect()->route('admin.legal-services.index')->with('success', 'Layanan bantuan hukum berhasil dihapus.');
    }
}
