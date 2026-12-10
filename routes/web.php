<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MaterialDownloadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\MaterialController as StudentMaterialController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\MaterialController as TeacherMaterialController;
use App\Http\Controllers\Teacher\QuestionBankController;
use App\Http\Controllers\Teacher\QuestionController;
use App\Http\Controllers\Teacher\QuizController;
use App\Http\Controllers\Student\AttemptController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;
use App\Http\Controllers\Student\ResultController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->get('/', function () {
    return redirect()->route(request()->user()->role . '.dashboard');
})->name('home');

Route::middleware('auth')->get('/profile', [ProfileController::class, 'show'])->name('profile.show');

// Download file materi (shared, diproteksi Policy)
Route::middleware('auth')->get('/materials/{material}/download', [MaterialDownloadController::class, 'download'])
    ->name('materials.download');

/*
|-- ADMIN --|
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::get('/users/guru', [UserManagementController::class, 'guruIndex'])->name('users.guru');
    Route::get('/users/siswa', [UserManagementController::class, 'siswaIndex'])->name('users.siswa');
    Route::get('/users/{role}/create', [UserManagementController::class, 'create'])
        ->whereIn('role', ['guru', 'siswa'])->name('users.create');
    Route::post('/users/{role}', [UserManagementController::class, 'store'])
        ->whereIn('role', ['guru', 'siswa'])->name('users.store');
    Route::get('/users/{role}/{user}/edit', [UserManagementController::class, 'edit'])
        ->whereIn('role', ['guru', 'siswa'])->name('users.edit');
    Route::put('/users/{role}/{user}', [UserManagementController::class, 'update'])
        ->whereIn('role', ['guru', 'siswa'])->name('users.update');
    Route::delete('/users/{role}/{user}', [UserManagementController::class, 'destroy'])
        ->whereIn('role', ['guru', 'siswa'])->name('users.destroy');
    Route::patch('/users/{role}/{user}/toggle', [UserManagementController::class, 'toggleActive'])
        ->whereIn('role', ['guru', 'siswa'])->name('users.toggle');

    Route::resource('majors', MajorController::class)->except(['show']);
    Route::resource('years', AcademicYearController::class)->except(['show']);
    Route::patch('/years/{year}/activate', [AcademicYearController::class, 'activate'])->name('years.activate');
    Route::resource('classes', ClassController::class)->except(['show']);
    Route::resource('subjects', SubjectController::class)->except(['show']);

    Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('logs.index');
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
});

/*
|-- GURU --|
*/
Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', [TeacherDashboard::class, 'index'])->name('dashboard');

    Route::resource('materials', TeacherMaterialController::class);
    Route::patch('/materials/{material}/toggle', [TeacherMaterialController::class, 'togglePublish'])
        ->name('materials.toggle');

    Route::resource('question-banks', QuestionBankController::class)->except(['show']);

    Route::resource('quizzes', QuizController::class);
    Route::patch('/quizzes/{quiz}/publish',   [QuizController::class, 'publish'])->name('quizzes.publish');
    Route::patch('/quizzes/{quiz}/unpublish', [QuizController::class, 'unpublish'])->name('quizzes.unpublish');
    Route::patch('/quizzes/{quiz}/close',     [QuizController::class, 'close'])->name('quizzes.close');
    Route::patch('/quizzes/{quiz}/reopen',    [QuizController::class, 'reopen'])->name('quizzes.reopen');

    Route::resource('quizzes.questions', QuestionController::class)->except(['index', 'show']);

    // Hasil Quiz
    Route::get('/results', [\App\Http\Controllers\Teacher\ResultController::class, 'index'])->name('results.index');
    Route::get('/results/export-excel', [\App\Http\Controllers\Teacher\ResultController::class, 'exportExcel'])->name('results.export-excel');
    Route::get('/results/export-pdf', [\App\Http\Controllers\Teacher\ResultController::class, 'exportPdf'])->name('results.export-pdf');

    // Leaderboard
    Route::get('/leaderboard', [\App\Http\Controllers\Teacher\LeaderboardController::class, 'index'])->name('leaderboard.index');
    Route::get('/leaderboard/export-excel', [\App\Http\Controllers\Teacher\LeaderboardController::class, 'exportExcel'])->name('leaderboard.export-excel');
    Route::get('/leaderboard/export-pdf', [\App\Http\Controllers\Teacher\LeaderboardController::class, 'exportPdf'])->name('leaderboard.export-pdf');

    Route::get('/reports', [\App\Http\Controllers\Teacher\ReportController::class, 'index'])->name('reports.index');

    Route::resource('announcements', \App\Http\Controllers\Teacher\AnnouncementController::class)->except(['show', 'edit', 'update']);
});

/*
|-- SISWA --|
*/
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');

    // Materi (tahap sebelumnya)
    Route::get('/materials', [StudentMaterialController::class, 'index'])->name('materials.index');
    Route::get('/materials/{material}', [StudentMaterialController::class, 'show'])->name('materials.show');
    Route::post('/materials/{material}/complete', [StudentMaterialController::class, 'complete'])
        ->name('materials.complete');

    // Quiz
    Route::get('/quizzes', [StudentQuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/start', [AttemptController::class, 'start'])->name('quizzes.start');

    // Attempt
    Route::get('/attempts/{attempt}', [AttemptController::class, 'show'])->name('attempts.show');
    Route::post('/attempts/{attempt}/answer', [AttemptController::class, 'saveAnswer'])->name('attempts.save-answer');
    Route::post('/attempts/{attempt}/submit', [AttemptController::class, 'submit'])->name('attempts.submit');
    Route::get('/attempts/{attempt}/result', [ResultController::class, 'result'])->name('attempts.result');

    // Riwayat
    Route::get('/history', [ResultController::class, 'history'])->name('history.index');

    // Leaderboard
    Route::get('/leaderboard', [\App\Http\Controllers\Student\LeaderboardController::class, 'index'])->name('leaderboard.index');

    // AI Chat
    Route::get('/ai-chat', [\App\Http\Controllers\Student\AiChatController::class, 'index'])->name('ai.chat');
    Route::post('/ai-chat/send', [\App\Http\Controllers\Student\AiChatController::class, 'send'])->name('ai.send');
    Route::post('/ai-chat/clear', [\App\Http\Controllers\Student\AiChatController::class, 'clear'])->name('ai.clear');

    Route::get('/announcements', [\App\Http\Controllers\Student\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/badges', [\App\Http\Controllers\Student\BadgeController::class, 'index'])->name('badges.index');
});

// Search & Notifications (Global untuk yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/search', [\App\Http\Controllers\SearchController::class, 'index'])->name('search');
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');
    
    Route::get('/profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});