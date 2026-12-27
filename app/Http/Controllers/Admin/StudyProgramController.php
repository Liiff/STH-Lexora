<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\ImageStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends AdminController
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('degree', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'program' => new StudyProgram,
            'action' => route('admin.study-programs.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();

        StudyProgram::query()->create([
            'name' => $data['name'],
            'degree' => $data['degree'],
            'description' => $data['description'],
            'hero_description' => $data['hero_description'] ?? null,
            'image_path' => $this->updateImage($request, null, 'study-programs'),
            'image_alt' => $data['image_alt'] ?? null,
        ]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $program): View
    {
        return view('admin.study-programs.form', [
            'program' => $program,
            'action' => route('admin.study-programs.update', $program),
            'method' => 'PUT',
        ]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $program): RedirectResponse
    {
        $data = $request->validated();

        $program->update([
            'name' => $data['name'],
            'degree' => $data['degree'],
            'description' => $data['description'],
            'hero_description' => $data['hero_description'] ?? null,
            'image_path' => $this->updateImage($request, $program->image_path, 'study-programs'),
            'image_alt' => $data['image_alt'] ?? null,
        ]);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $program): RedirectResponse
    {
        ImageStorage::delete($program->image_path);
        $program->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
