<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubjectRequest;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $yearId = $request->input('year');

        $subjects = Subject::with(['teacher:id,name', 'academicYear:id,name,semester'])
            ->withCount(['materials', 'quizzes', 'classes'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%"));
            })
            ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId))
            ->orderByDesc('academic_year_id')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $years = AcademicYear::orderByDesc('start_date')->get();

        return view('admin.subjects.index', compact('subjects', 'years', 'search', 'yearId'));
    }

    public function create(): View
    {
        return view('admin.subjects.form', [
            'subject' => new Subject(),
            ...$this->formData(),
        ]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $classIds = $data['class_ids'] ?? [];
            unset($data['class_ids']);

            $subject = Subject::create($data);
            $subject->classes()->sync($classIds);
        });

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Subject $subject): View
    {
        $subject->load('classes');

        return view('admin.subjects.form', [
            'subject' => $subject,
            ...$this->formData(),
        ]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        DB::transaction(function () use ($request, $subject) {
            $data = $request->validated();
            $classIds = $data['class_ids'] ?? [];
            unset($data['class_ids']);

            $subject->update($data);
            $subject->classes()->sync($classIds);
        });

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->materials()->exists() || $subject->quizzes()->exists()) {
            return back()->with(
                'error',
                'Tidak dapat menghapus mata pelajaran yang masih memiliki materi atau quiz.'
            );
        }

        $subject->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'teachers' => User::where('role', 'guru')->orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::with('major:id,name')->orderBy('name')->get(),
        ];
    }
}