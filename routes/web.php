<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\StaffController;

// ==================== 1. ROUTE PUBLIK (VISITOR TANPA LOGIN) ====================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman & proses Pendaftaran publik (tanpa login)
Route::get('/pendaftaran', [RegistrationController::class, 'create'])->name('pendaftaran');
Route::post('/pendaftaran', [RegistrationController::class, 'store'])->name('pendaftaran.store');

// Endpoint kuota kursus (dipakai fetch di halaman pendaftaran)
Route::get('/api/course-availability', [RegistrationController::class, 'availability'])
    ->name('course.availability');

// Route Autentikasi (Login, Logout, Forgot & Reset Password)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// ==================== 2. ROUTE STAFF (ADMIN & OPERATOR) ====================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Course: Admin & Operator bisa lihat, tambah, edit (tanpa delete)
    Route::resource('courses', CourseController::class)->except(['destroy', 'index', 'show']);

    // Participant: Admin & Operator bisa lihat, tambah, edit (tanpa delete)
    Route::resource('participants', ParticipantController::class)->except(['destroy']);

    // Enrollment: hanya bisa diakses setelah login sebagai staff
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store', 'update']);
});

// ==================== 3. ROUTE KHUSUS ADMIN ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Delete Course & Participant hanya untuk Admin
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    // Kelola akun Admin & Operator hanya untuk Admin
    Route::resource('staff', StaffController::class)->only(['index', 'store', 'update', 'destroy']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    Route::get('/audit-logs', function (\Illuminate\Http\Request $r) {
        $logs = \App\Models\AuditLog::query()
            ->when($r->action, fn ($q, $v) => $q->where('action', $v))
            ->when($r->module, fn ($q, $v) => $q->where('module', $v))
            ->when($r->user, fn ($q, $v) => $q->where('user_name', 'like', "%$v%"))
            ->when($r->date, fn ($q, $v) => $q->whereDate('created_at', $v))
            ->latest('id')->paginate(15)->withQueryString();

        return view('audit', compact('logs'));
    })->name('audit.index');
});

// Katalog kursus publik
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->whereNumber('course')->name('courses.show');
