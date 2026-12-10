<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;

class QuizAttemptPolicy
{
    public function view(User $user, QuizAttempt $attempt): bool
    {
        return $user->id === $attempt->student_id
            || $user->id === $attempt->quiz->teacher_id
            || $user->isAdmin();
    }

    public function saveAnswer(User $user, QuizAttempt $attempt): bool
    {
        return $user->id === $attempt->student_id
            && $attempt->isInProgress()
            && now()->lessThanOrEqualTo($attempt->expires_at);
    }

    public function submit(User $user, QuizAttempt $attempt): bool
    {
        return $user->id === $attempt->student_id;
    }
}