<?php

namespace App\Policies;

use App\Models\QuestionBank;
use App\Models\User;

class QuestionBankPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isGuru();
    }

    public function view(User $user, QuestionBank $bank): bool
    {
        return $user->isGuru() && $bank->teacher_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isGuru();
    }

    public function update(User $user, QuestionBank $bank): bool
    {
        return $user->isGuru() && $bank->teacher_id === $user->id;
    }

    public function delete(User $user, QuestionBank $bank): bool
    {
        return $this->update($user, $bank);
    }
}