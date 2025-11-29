<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Teachers\AttendanceController as TeacherAttendanceController;
use Illuminate\Support\Facades\Route;

// Home / Welcome
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Student management
    Route::resource('students', StudentController::class);

    // Attendance (general)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/mark', [AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('/attendance/monthly', [AttendanceController::class, 'monthlyReport'])->name('attendance.monthly');

    // Teacher management (excluding show to avoid conflicts)
    Route::resource('teachers', TeacherController::class)->except(['show']);

    // Teacher-specific attendance
    Route::prefix('teachers')->group(function () {
        Route::get('attendance', [TeacherAttendanceController::class, 'index'])->name('teachers.attendance.index');
        Route::post('attendance/mark', [TeacherAttendanceController::class, 'mark'])->name('teachers.attendance.mark');
        Route::get('attendance/report', [TeacherAttendanceController::class, 'report'])->name('teachers.attendance.report');
    });

    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
