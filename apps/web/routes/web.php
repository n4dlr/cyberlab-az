<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CtfController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\LabController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\OpenApiController;
use App\Http\Controllers\QuizReviewController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// Açıq səhifələr və OpenAPI
Route::get('/', [LearningController::class, 'home'])->name('home');
Route::get('/api/openapi.json', [OpenApiController::class, 'spec'])->name('openapi');

// Autentifikasiya səhifələri
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/password/reset', [AuthController::class, 'showPasswordReset'])->name('password.reset.view');

// Autentifikasiya API və form əməliyyatları (Rate limited)
Route::middleware('throttle:auth')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/auth/password/reset', [AuthController::class, 'resetPassword'])->name('auth.password.reset');
});

// Daxil olmuş istifadəçi (2FA və etika mərhələləri)
Route::middleware(['auth.platform', 'throttle:api'])->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

    Route::get('/2fa/setup', [AuthController::class, 'showTwoFactorSetup'])->name('2fa.setup.view');
    Route::get('/2fa/verify', [AuthController::class, 'showTwoFactorVerify'])->name('2fa.verify.view');
    Route::post('/auth/2fa/enable', [AuthController::class, 'enableTwoFactor'])->name('auth.2fa.enable');
    Route::post('/auth/2fa/verify', [AuthController::class, 'verifyTwoFactor'])
        ->middleware('throttle:auth')
        ->name('auth.2fa.verify');

    Route::get('/ethics', [AuthController::class, 'showEthics'])->name('ethics.view');
    Route::post('/ethics/accept', [AuthController::class, 'acceptEthics'])->name('ethics.accept');
});

// Tam icazəli platforma marşrutları (2FA + Etik qaydalar tələb olunur)
Route::middleware(['auth.platform', '2fa.admin', 'ethics', 'throttle:api'])->group(function () {
    Route::get('/dashboard', [LearningController::class, 'dashboard'])->name('dashboard');
    Route::get('/placement-test', [LearningController::class, 'placementShow'])->name('placement.show');
    Route::post('/placement-test', [LearningController::class, 'placementSubmit'])->name('placement.submit');

    Route::get('/roadmap', [LearningController::class, 'roadmap'])->name('roadmap');
    Route::get('/lessons/{id}', [LearningController::class, 'showLesson'])->name('lessons.show');
    Route::post('/lessons/{id}/progress', [LearningController::class, 'updateProgress'])->name('lessons.progress');
    Route::put('/lessons/{id}/note', [LearningController::class, 'saveNote'])->name('lessons.note');
    Route::post('/lessons/{id}/note', [LearningController::class, 'saveNote'])->name('lessons.note.post');
    Route::post('/lessons/{id}/bookmarks', [LearningController::class, 'toggleBookmark'])->name('lessons.bookmark');

    Route::get('/search', [LearningController::class, 'search'])->name('search');
    Route::get('/glossary', [LearningController::class, 'glossary'])->name('glossary');
    Route::get('/cheatsheets', [LearningController::class, 'cheatsheets'])->name('cheatsheets');
    Route::get('/profile', [LearningController::class, 'profile'])->name('profile');
    Route::get('/certificate', [CertificateController::class, 'show'])->name('certificate.show');
    Route::post('/profile/preferences', [AuthController::class, 'updatePreferences'])->name('profile.preferences');

    Route::get('/quizzes/{id}', [QuizReviewController::class, 'showQuiz'])->name('quizzes.show');
    Route::post('/quizzes/{id}/attempts', [QuizReviewController::class, 'submitAttempt'])->name('quizzes.attempts');

    Route::get('/review', [QuizReviewController::class, 'reviewPage'])->name('review');
    Route::get('/review/due', [QuizReviewController::class, 'dueReviews'])->name('review.due');
    Route::post('/review/{card}/answer', [QuizReviewController::class, 'answerReview'])->name('review.answer');

    // Lab marşrutları (PHASE 2)
    Route::get('/labs/{id}', [LabController::class, 'show'])->name('labs.show');
    Route::post('/labs/{id}/start', [LabController::class, 'start'])->name('labs.start');
    Route::post('/lab-instances/{id}/stop', [LabController::class, 'stop'])->name('lab_instances.stop');
    Route::post('/lab-instances/{id}/reset', [LabController::class, 'reset'])->name('lab_instances.reset');
    Route::post('/lab-instances/{id}/extend', [LabController::class, 'extend'])->name('lab_instances.extend');
    Route::get('/lab-instances/{id}/terminal', [LabController::class, 'terminal'])->name('lab_instances.terminal');
    Route::post('/lab-instances/{id}/verify', [LabController::class, 'verify'])->name('lab_instances.verify');

    // CTF, Hint, Writeup və Leaderboard marşrutları (PHASE 3)
    Route::get('/challenges', [CtfController::class, 'index'])->name('challenges.index');
    Route::get('/challenges/{slug}', [CtfController::class, 'show'])->name('challenges.show');
    Route::post('/challenges/{id}/submit', [CtfController::class, 'submit'])
        ->middleware('throttle:auth')
        ->name('challenges.submit');
    Route::post('/challenges/{id}/writeups', [CtfController::class, 'submitWriteup'])->name('challenges.writeups');
    Route::post('/hints/{id}/unlock', [CtfController::class, 'unlockHint'])->name('hints.unlock');
    Route::get('/leaderboard', [CtfController::class, 'leaderboard'])->name('leaderboard');

    // Komandalar və CTF yarışları (PHASE 5)
    Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::post('/teams/join', [TeamController::class, 'join'])->name('teams.join');

    // Hesabat redaktoru (PHASE 4)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

    // Müəllim paneli (instructor və admin)
    Route::middleware('role:instructor,admin')->group(function () {
        Route::get('/instructor', [InstructorController::class, 'index'])->name('instructor.index');
        Route::post('/instructor/writeups/{id}/status', [InstructorController::class, 'reviewWriteup'])->name('instructor.writeups.review');
        Route::post('/instructor/reports/{id}/grade', [ReportController::class, 'grade'])->name('instructor.reports.grade');
    });

    // Admin marşrutları (Yalnız admin rolu + məcburi 2FA)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
        Route::post('/admin/content/import', [AdminController::class, 'importContent'])->name('admin.content.import');
        Route::post('/admin/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
        Route::post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUserDisabled'])->name('admin.users.toggle');
        Route::post('/admin/events', [AdminController::class, 'createEvent'])->name('admin.events.store');
        Route::get('/admin/lab-instances', [LabController::class, 'adminIndex'])->name('admin.lab_instances');
        Route::get('/admin/audit-logs', [AdminController::class, 'auditLogs'])->name('admin.audit_logs');
    });
});
