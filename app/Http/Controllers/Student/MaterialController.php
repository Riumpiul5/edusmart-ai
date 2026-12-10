<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialProgress;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;


class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $siswa = Auth::user();
        $search = trim((string) $request->input('q'));
        $subjectId = $request->input('subject');

        // Kelas aktif → mapel → materi
        $classIds = collect();

        if (method_exists($siswa, 'activeClasses')) {
            $classIds = $siswa->activeClasses()->pluck('classes.id');
        } elseif (method_exists($siswa, 'classes')) {
            $classIds = $siswa->classes()->pluck('classes.id');
        }

        $subjectIds = Subject::whereHas('classes', fn ($q) => $q->whereIn('classes.id', $classIds))
            ->pluck('id');

        $materialsQuery = Material::whereIn('subject_id', $subjectIds)
            ->where('is_published', true)
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($subjectId, fn ($q) => $q->where('subject_id', $subjectId));

        $materials = (clone $materialsQuery)
            ->with([
                'subject:id,name',
                'progress' => fn ($q) => $q->where('student_id', $siswa->id),
            ])
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        $subjects = Subject::whereIn('id', $subjectIds)->orderBy('name')->get(['id', 'name']);

        // Progress keseluruhan
        $totalAvailable = (clone $materialsQuery)->count();
        $completedCount = MaterialProgress::where('student_id', $siswa->id)
            ->where('is_completed', true)
            ->whereHas('material', fn ($q) => $q->whereIn('subject_id', $subjectIds)->where('is_published', true))
            ->count();

        return view('student.materials.index', compact(
            'materials', 'subjects', 'search', 'subjectId',
            'totalAvailable', 'completedCount'
        ));
    }

    public function show(Material $material): View
    {
        Gate::authorize('view', $material);

        $material->load('subject:id,name', 'teacher:id,name');

        $progress = MaterialProgress::where('material_id', $material->id)
            ->where('student_id', Auth::id())
            ->first();

        return view('student.materials.show', compact('material', 'progress'));
    }

    public function complete(Material $material): RedirectResponse
    {
        Gate::authorize('view', $material);

        MaterialProgress::updateOrCreate(
            [
                'material_id' => $material->id,
                'student_id' => Auth::id(),
            ],
            [
                'is_completed' => true,
                'completed_at' => now(),
            ]
        );

        return back()->with('success', 'Materi berhasil ditandai selesai.');
    }
}