<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'guru', 'siswa'], true);
    }

    public function view(User $user, Material $material): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isGuru()) {
            return $material->teacher_id === $user->id;
        }

        if ($user->isSiswa()) {
            if (!$material->is_published) {
                return false;
            }

            // Harus terdaftar di kelas yang punya mapel ini
            return $user->activeClasses()
                ->whereHas('subjects', fn ($q) => $q->where('subjects.id', $material->subject_id))
                ->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isGuru();
    }

    public function update(User $user, Material $material): bool
    {
        return $user->isGuru() && $material->teacher_id === $user->id;
    }

    public function delete(User $user, Material $material): bool
    {
        return $this->update($user, $material);
    }

    public function download(User $user, Material $material): bool
    {
        return $this->view($user, $material);
    }
}