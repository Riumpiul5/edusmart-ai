<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClassRequest;
use App\Models\AcademicYear;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));
        $yearId = $request->input('year');

        $classes = SchoolClass::with(['major:id,name,code', 'academicYear:id,name,semester', 'homeroomTeacher:id,name'])
            ->withCount('students')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$search}%"));
            })
            ->when($yearId, fn ($q) => $q->where('academic_year_id', $yearId))
            ->orderByDesc('academic_year_id')
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $years = AcademicYear::orderByDesc('start_date')->get();

        return view('admin.classes.index', compact('classes', 'years', 'search', 'yearId'));
    }

    public function create(): View
    {
        return view('admin.classes.form', [
            'class' => new SchoolClass(['level' => 'X']),
            ...$this->formData(),
        ]);
    }

    public function store(ClassRequest $request): RedirectResponse
    {
        SchoolClass::create($request->validated());

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $class): View
    {
        return view('admin.classes.form', [
            'class' => $class,
            ...$this->formData(),
        ]);
    }

    public function update(ClassRequest $request, SchoolClass $class): RedirectResponse
    {
        $class->update($request->validated());

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        if ($class->students()->exists()) {
            return back()->with(
                'error',
                'Tidak dapat menghapus kelas yang masih memiliki siswa. Pindahkan siswa terlebih dahulu.'
            );
        }

        $class->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'majors' => Major::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('start_date')->get(),
            'teachers' => User::where('role', 'guru')->orderBy('name')->get(),
        ];
    }
}