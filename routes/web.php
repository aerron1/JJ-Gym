<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\Admin\AnnouncementController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Default welcome page
Route::get('/', function () {
    return view('welcome');
});

// ===================== ADMIN ROUTES =====================
Route::prefix('admin')->middleware(['auth'])->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    // Trainer Management
    Route::get('/trainer', [TrainerController::class, 'index'])->name('admin.trainer');
    Route::post('/trainer', [TrainerController::class, 'store'])->name('admin.trainer.store');
    Route::get('/trainer/{id}/edit', [TrainerController::class, 'edit'])->name('admin.trainer.edit');
    Route::put('/trainer/{id}', [TrainerController::class, 'update'])->name('admin.trainer.update');
    Route::delete('/trainer/{id}', [TrainerController::class, 'destroy'])->name('admin.trainer.destroy');

    // ✅ Member Management (Admin Only)
    Route::get('/member', [MemberController::class, 'adminIndex'])->name('admin.member');
    Route::post('/member/store', [MemberController::class, 'store'])->name('admin.member.store');
    Route::put('/member/update/{id}', [MemberController::class, 'update'])->name('admin.member.update');
    Route::delete('/member/destroy/{id}', [MemberController::class, 'destroy'])->name('admin.member.destroy');
});

// ===================== USER ROUTES =====================
Route::middleware(['auth'])->group(function () {

    // User Dashboard
    Route::get('/dashboard', [MemberController::class, 'userDashboard'])->name('user.dashboard');

    // Attendance
    Route::post('/attendance/checkin/{id}', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
    Route::post('/attendance/checkout/{id}', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');

    // Payment acceptance
    Route::post('/accept-payment/{id}', [MemberController::class, 'acceptPayment'])->name('accept.payment');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware('auth')->group(function () {
    Route::post('/members/store', [MemberController::class, 'store'])->name('members.store');
});
Route::middleware('auth')->group(function () {
    Route::put('/members/update/{id}', [MemberController::class, 'update'])->name('members.update');
});




Route::middleware(['auth'])->group(function () {
    // === ADMIN MEMBER ROUTES ===
    Route::get('/admin/member', [MemberController::class, 'index'])->name('admin.members.index');
    Route::post('/admin/member/store', [MemberController::class, 'store'])->name('admin.members.store');
    Route::put('/admin/member/update/{id}', [MemberController::class, 'update'])->name('admin.members.update');

    Route::delete('/admin/member/delete/{id}', [MemberController::class, 'destroy'])->name('admin.members.destroy');

    // === USER MEMBER ROUTES ===
    Route::get('/dashboard', [MemberController::class, 'userDashboard'])->name('user.dashboard');
    Route::post('/members/store', [MemberController::class, 'store'])->name('members.store');
    Route::put('/members/update/{id}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/delete/{id}', [MemberController::class, 'destroy'])->name('members.destroy');
});


// Admin Attendance Page
Route::get('/admin/attendance', [AttendanceController::class, 'index'])->name('admin.attendance');

Route::get('/attendance/auto-reset', [AttendanceController::class, 'autoResetDailyAttendance'])->name('attendance.autoReset');
Route::get('/admin/announcement', [AnnouncementController::class, 'index'])->name('admin.announcement');
Route::post('/admin/announcement', [AnnouncementController::class, 'store'])->name('admin.announcement.store');





require __DIR__ . '/auth.php';
