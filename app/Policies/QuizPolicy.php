<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isGuru();
    }

    public function view(User $user, Quiz $quiz): bool
    {
        return $user->isAdmin()
            || ($user->isGuru() && $quiz->teacher_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->isGuru();
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->isGuru() && $quiz->teacher_id === $user->id;
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $this->update($user, $quiz) && ! $quiz->hasAttempts();
    }

    public function publish(User $user, Quiz $quiz): bool
    {
        return $this->update($user, $quiz) && $quiz->canBePublished();
    }

    public function modifyQuestions(User $user, Quiz $quiz): bool
    {
        return $this->update($user, $quiz) && $quiz->canModifyQuestions();
    }
}