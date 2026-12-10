<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicYearRequest;
use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AcademicYearController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));

        $years = AcademicYear::withCount(['classes', 'subjects'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('start_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.years.index', compact('years', 'search'));
    }

    public function create(): View
    {
        return view('admin.years.form', ['year' => new AcademicYear(['semester' => 'Ganjil'])]);
    }

    public function store(AcademicYearRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            if (! empty($data['is_active'])) {
                AcademicYear::where('is_active', true)->update(['is_active' => false]);
            }

            AcademicYear::create($data);
        });

        return redirect()
            ->route('admin.years.index')
            ->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function edit(AcademicYear $year): View
    {
        return view('admin.years.form', compact('year'));
    }

    public function update(AcademicYearRequest $request, AcademicYear $year): RedirectResponse
    {
        DB::transaction(function () use ($request, $year) {
            $data = $request->validated();

            if (! empty($data['is_active'])) {
                AcademicYear::where('is_active', true)
                    ->where('id', '!=', $year->id)
                    ->update(['is_active' => false]);
            }

            $year->update($data);
        });

        return redirect()
            ->route('admin.years.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(AcademicYear $year): RedirectResponse
    {
        if ($year->classes()->exists() || $year->subjects()->exists()) {
            return back()->with(
                'error',
                'Tidak dapat menghapus tahun ajaran yang sudah memiliki kelas atau mata pelajaran.'
            );
        }

        $year->delete();

        return redirect()
            ->route('admin.years.index')
            ->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    public function activate(AcademicYear $year): RedirectResponse
    {
        DB::transaction(function () use ($year) {
            AcademicYear::where('is_active', true)
                ->where('id', '!=', $year->id)
                ->update(['is_active' => false]);

            $year->update(['is_active' => true]);
        });

        return back()->with('success', 'Tahun ajaran berhasil diaktifkan.');
    }
}