<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function guruIndex(Request $request): View
    {
        return $this->listByRole($request, 'guru');
    }

    public function siswaIndex(Request $request): View
    {
        return $this->listByRole($request, 'siswa');
    }

    private function listByRole(Request $request, string $role): View
    {
        $search = trim((string) $request->input('q'));

        $users = User::where('role', $role)
            ->when($search !== '', function ($q) use ($search, $role) {
                $q->where(function ($sub) use ($search, $role) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere($role === 'guru' ? 'nip' : 'nis', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    public function create(string $role): View
    {
        abort_unless(in_array($role, ['guru', 'siswa'], true), 404);

        return view('admin.users.form', [
            'role' => $role,
            'user' => new User(['role' => $role, 'is_active' => true]),
        ]);
    }

    public function store(UserRequest $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, ['guru', 'siswa'], true), 404);

        $data = $request->validated();
        $data['role'] = $role;
        $data['is_active'] = $request->boolean('is_active', true);

        if ($role === 'guru') {
            $data['nis'] = null;
        } else {
            $data['nip'] = null;
        }

        User::create($data);

        return redirect()
            ->route("admin.users.{$role}")
            ->with('success', ucfirst($role) . ' berhasil ditambahkan.');
    }

    public function edit(string $role, User $user): View
    {
        abort_unless(in_array($role, ['guru', 'siswa'], true), 404);
        abort_unless($user->role === $role, 404);

        return view('admin.users.form', compact('role', 'user'));
    }

    public function update(UserRequest $request, string $role, User $user): RedirectResponse
    {
        abort_unless($user->role === $role, 404);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($role === 'guru') {
            $data['nis'] = null;
        } else {
            $data['nip'] = null;
        }

        $user->update($data);

        return redirect()
            ->route("admin.users.{$role}")
            ->with('success', ucfirst($role) . ' berhasil diperbarui.');
    }

    public function destroy(string $role, User $user): RedirectResponse
    {
        abort_unless($user->role === $role, 404);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->isGuru()) {
            $deps = $user->subjects()->exists()
                || $user->materialsCreated()->exists()
                || $user->quizzesCreated()->exists()
                || $user->questionBanks()->exists();

            if ($deps) {
                return back()->with(
                    'error',
                    'Tidak dapat menghapus guru yang masih memiliki mata pelajaran, materi, quiz, atau bank soal. Hapus data terkait terlebih dahulu.'
                );
            }
        }

        $user->delete();

        return redirect()
            ->route("admin.users.{$role}")
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    public function toggleActive(string $role, User $user): RedirectResponse
    {
        abort_unless($user->role === $role, 404);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status pengguna berhasil diubah.');
    }
}