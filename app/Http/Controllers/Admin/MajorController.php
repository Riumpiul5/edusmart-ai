<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MajorRequest;
use App\Models\Major;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MajorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('q'));

        $majors = Major::withCount('classes')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(fn ($sub) => $sub
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%"));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.majors.index', compact('majors', 'search'));
    }

    public function create(): View
    {
        return view('admin.majors.form', ['major' => new Major()]);
    }

    public function store(MajorRequest $request): RedirectResponse
    {
        Major::create($request->validated());

        return redirect()
            ->route('admin.majors.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major): View
    {
        return view('admin.majors.form', compact('major'));
    }

    public function update(MajorRequest $request, Major $major): RedirectResponse
    {
        $major->update($request->validated());

        return redirect()
            ->route('admin.majors.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major): RedirectResponse
    {
        if ($major->classes()->exists()) {
            return back()->with(
                'error',
                'Tidak dapat menghapus jurusan yang masih memiliki kelas.'
            );
        }

        $major->delete();

        return redirect()
            ->route('admin.majors.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }
}