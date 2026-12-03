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
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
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
    Route::resource('courses', CourseController::class)->except(['destroy']);

    // Participant: Admin & Operator bisa lihat, tambah, edit (tanpa delete)
    Route::resource('participants', ParticipantController::class)->except(['destroy', 'show']);

    // Enrollment: hanya bisa diakses setelah login sebagai staff
    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);
});

// ==================== 3. ROUTE KHUSUS ADMIN ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Delete Course & Participant hanya untuk Admin
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    // Kelola akun Admin & Operator hanya untuk Admin
    Route::resource('staff', StaffController::class)->only(['index', 'store', 'update', 'destroy']);
});