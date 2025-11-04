<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\MyProfileController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\AdminActivityController;
use App\Http\Controllers\AlumniActivityController;
use App\Http\Controllers\StudentActivityController;
use App\Http\Controllers\AlumniListController;
use App\Http\Controllers\KaunselingController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;


// ───────────────────────────────
// Halaman Utama (Home)
// ───────────────────────────────
Route::get('/', function () {
    if (!Session::has('user')) {
        return redirect('/login');
    }
    return view('home');
})->name('home');

// ───────────────────────────────
// Login & Register
// ───────────────────────────────
Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::get('/logout', function () {
    Session::flush();
    return redirect('/login');
})->name('logout');

Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

// ───────────────────────────────
// API untuk Home Page
// ───────────────────────────────
Route::get('/api/user', function () {
    if (!Session::has('user')) {
        return response()->json(['status' => 'error']);
    }

    $sessionUser = Session::get('user');
    $user = \App\Models\User::find($sessionUser['id']);

    if (!$user) {
        return response()->json(['status' => 'error']);
    }

    return response()->json([
        'status' => 'success',
        'user' => [
            'id' => $user->id,
            'fullname' => $user->fullname,
            'email' => $user->email,
            'role' => $user->role,
            'image' => $user->image,
        ]
    ]);
});

// ───────────────────────────────
// Contoh halaman lain
// ───────────────────────────────
Route::get('/unit_kaunseling', function () {
    if (!Session::has('user')) return redirect('/login');
    return '<h1>Unit Kaunseling</h1><a href="/">Kembali</a>';
});

// My Profile
Route::get('/my-profile', [MyProfileController::class, 'index'])->name('my-profile');
Route::post('/my-profile', [MyProfileController::class, 'update'])->name('my-profile.update');

// Change Password
Route::get('/change-password', [ChangePasswordController::class, 'index'])->name('change-password');
Route::post('/change-password', [ChangePasswordController::class, 'update'])->name('change-password.update');


Route::get('/admin/aktiviti', [AdminActivityController::class, 'index'])->name('admin.aktiviti');

// Delete routes using controller
Route::post('/admin/aktiviti/delete-comment', [AdminActivityController::class, 'deleteComment'])
    ->name('comment.delete');

Route::post('/admin/aktiviti/delete-statement', [AdminActivityController::class, 'deleteStatement'])
    ->name('statement.delete');

Route::get('/alumni/aktiviti', [AlumniActivityController::class, 'index'])->name('alumni.aktiviti');
Route::post('/alumni/aktiviti/statement', [AlumniActivityController::class, 'storeStatement'])->name('alumni.aktiviti.statement');
Route::post('/alumni/aktiviti/comment', [AlumniActivityController::class, 'storeComment'])->name('alumni.aktiviti.comment');

Route::get('/student/aktiviti', [StudentActivityController::class, 'index'])->name('student.aktiviti');
Route::post('/student/aktiviti/comment', [StudentActivityController::class, 'storeComment'])->name('student.aktiviti.comment');

Route::get('/kaunseling/senarai', [AlumniListController::class, 'index'])->name('kaunseling.senarai');
Route::post('/kaunseling/senarai/delete/{id}', [AlumniListController::class, 'destroy'])->name('kaunseling.senarai.delete');

Route::get('/kaunseling/profile/{id}', [AlumniListController::class, 'showProfile'])->name('kaunseling.profile');

Route::get('/unit_kaunseling', [AlumniListController::class, 'kaunselingIndex'])->name('unit_kaunseling');

Route::get('/unit_kaunseling/material_list', [AlumniListController::class, 'senaraiBahan'])->name('unit_kaunseling.material_list');
Route::post('/unit_kaunseling/material_list/delete/{id}', [AlumniListController::class, 'padamBahan'])->name('unit_kaunseling.material_list.delete');
Route::get('/unit_kaunseling/bahan/upload', [AlumniListController::class, 'showMuatNaik'])->name('unit_kaunseling.bahan.upload');
Route::post('/unit_kaunseling/bahan/upload', [AlumniListController::class, 'simpanBahan'])->name('unit_kaunseling.bahan.simpan');

// 📋 Senarai permohonan
Route::get('/kaunseling/index', [KaunselingController::class, 'indexPermohonan'])
    ->name('kaunseling.index');

// 📝 Borang permohonan
Route::get('/kaunseling/borang', [KaunselingController::class, 'borang'])
    ->name('kaunseling.borang');

// 💾 Simpan borang
Route::post('/kaunseling/borang', [KaunselingController::class, 'simpan'])
    ->name('kaunseling.borang.simpan');

// 🔄 Kemas status (admin)
Route::post('/kaunseling/update-status', [KaunselingController::class, 'updateStatus'])
    ->name('kaunseling.update.status');

// 🔍 Butiran permohonan
Route::get('/kaunseling/butiran/{id}', [KaunselingController::class, 'showButiran'])
    ->name('kaunseling.butiran');

// Lupa Kata Laluan
Route::get('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'showForm'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// Reset Kata Laluan
Route::get('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset')
    ->middleware('web');

Route::post('/reset-password', [\App\Http\Controllers\ResetPasswordController::class, 'showResetForm'])
    ->middleware('web');

Route::get('/test-reset', function () {
    // Guna token yang wujud dalam database
    $token = DB::table('password_reset_tokens')->first()->token ?? 'test123';
    return view('auth.reset-password', ['message' => '']);
});

