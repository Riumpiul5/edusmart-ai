<?php

namespace App\Providers;

use App\Models\Material;
use App\Models\QuestionBank;
use App\Models\Quiz;
use App\Policies\MaterialPolicy;
use App\Policies\QuestionBankPolicy;
use App\Policies\QuizPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\QuizAttempt;
use App\Policies\QuizAttemptPolicy;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Material::class, MaterialPolicy::class);
        Gate::policy(Quiz::class, QuizPolicy::class);
        Gate::policy(QuestionBank::class, QuestionBankPolicy::class);
        Gate::policy(QuizAttempt::class, QuizAttemptPolicy::class);
    }
}