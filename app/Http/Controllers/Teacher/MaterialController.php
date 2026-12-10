<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\MaterialRequest;
use App\Models\Material;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Services\ActivityLogger;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $guru = Auth::user();
        $search = trim((string) $request->input('q'));
        $subjectId = $request->input('subject');

        $materials = Material::with('subject:id,name')
            ->where('teacher_id', $guru->id)
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $subjects = $this->teacherSubjects();

        return view('teacher.materials.index', compact('materials', 'subjects', 'search', 'subjectId'));
    }

    public function create(): View
    {
        return view('teacher.materials.form', [
            'material' => new Material(['is_published' => true]),
            'subjects' => $this->teacherSubjects(),
        ]);
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['teacher_id'] = Auth::id();
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? now() : null;
        unset($data['file']);

        $material = Material::create($data);

        ActivityLogger::log('material.created', 'Membuat materi: ' . $material->title, $material);

        if ($request->hasFile('file')) {
            $this->attachFile($material, $request->file('file'));
        }

        return redirect()
            ->route('guru.materials.index')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function show(Material $material): View
    {
        Gate::authorize('view', $material);

        $material->load('subject:id,name', 'teacher:id,name');

        return view('teacher.materials.show', compact('material'));
    }

    public function edit(Material $material): View
    {
        Gate::authorize('update', $material);

        return view('teacher.materials.form', [
            'material' => $material,
            'subjects' => $this->teacherSubjects(),
        ]);
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        Gate::authorize('update', $material);

        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published'] && !$material->published_at) {
            $data['published_at'] = now();
        } elseif (!$data['is_published']) {
            $data['published_at'] = null;
        }

        unset($data['file']);
        $material->update($data);

        if ($request->hasFile('file')) {
            if ($material->file_path) {
                Storage::disk('local')->delete($material->file_path);
            }
            $this->attachFile($material, $request->file('file'));
        }

        return redirect()
            ->route('guru.materials.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        Gate::authorize('delete', $material);

        // File otomatis terhapus via model event (booted)
        $material->delete();

        return redirect()
            ->route('guru.materials.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    public function togglePublish(Material $material): RedirectResponse
    {
        Gate::authorize('update', $material);

        $publish = !$material->is_published;
        $material->update([
            'is_published' => $publish,
            'published_at' => $publish ? now() : null,
        ]);

        return back()->with(
            'success',
            $publish ? 'Materi dipublikasikan.' : 'Materi ditarik dari publikasi.'
        );
    }

    /**
     * Simpan file secara privat di storage/app/private/materials/{subject_id}/.
     */
    private function attachFile(Material $material, $file): void
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $filename = Str::slug($material->title) . '-' . uniqid() . '.' . $ext;
        $path = $file->storeAs("materials/{$material->subject_id}", $filename, 'local');

        $material->update([
            'file_path' => $path,
            'file_original_name' => $file->getClientOriginalName(),
            'file_type' => $this->detectType($ext),
            'file_size' => $file->getSize(),
        ]);
    }

    private function detectType(string $ext): string
    {
        return match ($ext) {
            'pdf' => 'pdf',
            'doc', 'docx' => 'docx',
            'ppt', 'pptx' => 'pptx',
            'jpg', 'jpeg', 'png' => 'image',
            default => 'file',
        };
    }

    private function teacherSubjects()
    {
        $user = Auth::user();

        if (! $user) {
            return Subject::query()->orderBy('name')->get(['id', 'name']);
        }

        if (method_exists($user, 'subjects')) {
            return $user->subjects()->orderBy('name')->get(['id', 'name']);
        }

        if (method_exists($user, 'teacher') && $user->teacher && method_exists($user->teacher, 'subjects')) {
            return $user->teacher->subjects()->orderBy('name')->get(['id', 'name']);
        }

        return Subject::query()->orderBy('name')->get(['id', 'name']);
    }
}