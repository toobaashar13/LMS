<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuperAdminAuthController;
use App\Http\Controllers\SchoolAdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\SchoolController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function() {
    return view('test');
});


// -------------------- Super Admin Routes --------------------
// Login form
Route::get('/super-admin/login', [SuperAdminAuthController::class, 'showLoginForm'])->name('super_admin.login');
Route::post('/super-admin/login', [SuperAdminAuthController::class, 'login'])->name('super_admin.login.submit');
Route::post('/super-admin/logout', [SuperAdminAuthController::class, 'logout'])->name('super_admin.logout');
Route::prefix('super-admin')->middleware('auth:super_admin')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('super_admin.dashboard');

    // Schools
   
    // Schools CRUD
    Route::get('/schools', [SchoolController::class, 'index'])->name('super_admin.schools.index');
    Route::get('/schools/create', [SchoolController::class, 'create'])->name('super_admin.schools.create');
    Route::post('/schools/store', [SchoolController::class, 'store'])->name('super_admin.schools.store');
    Route::get('/schools/{id}/edit', [SchoolController::class, 'edit'])->name('super_admin.schools.edit');
    Route::get('/schools/{id}/show', [SchoolController::class, 'show'])->name('super_admin.schools.show');
    Route::put('/schools/{id}/update', [SchoolController::class, 'update'])->name('super_admin.schools.update');
    Route::patch('/schools/{id}/toggle', [SchoolController::class, 'toggleStatus'])->name('super_admin.schools.toggle');
    // Teachers CRUD
    Route::get('/teachers', [TeacherController::class, 'index'])->name('super_admin.teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('super_admin.teachers.create');
    Route::post('/teachers/store', [TeacherController::class, 'store'])->name('super_admin.teachers.store');
    Route::get('/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('super_admin.teachers.edit');
    Route::get('/teachers/{id}/show', [TeacherController::class, 'show'])->name('super_admin.teachers.show');
    Route::put('/teachers/{id}/update', [TeacherController::class, 'update'])->name('super_admin.teachers.update');
    Route::patch('/teachers/{id}/toggle', [TeacherController::class, 'toggleStatus'])->name('super_admin.teachers.toggle');
});

// -------------------- School Admin Routes --------------------
Route::prefix('school-admin')->middleware('auth:school_admin')->group(function () {
    Route::get('/dashboard', [SchoolAdminController::class, 'dashboard'])->name('school_admin.dashboard');

    // Students
    Route::get('/students', [SchoolAdminController::class, 'students'])->name('school_admin.students');

    // Teachers
    Route::get('/teachers', [SchoolAdminController::class, 'teachers'])->name('school_admin.teachers');
});

// -------------------- Teacher Routes --------------------
Route::prefix('teacher')->middleware('auth:teacher')->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
    Route::get('/classes', [TeacherController::class, 'myClasses'])->name('teacher.classes');
});

// -------------------- Student Routes --------------------
Route::prefix('student')->middleware('auth:student')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/courses', [StudentController::class, 'myCourses'])->name('student.courses');
    Route::get('/grades', [StudentController::class, 'myGrades'])->name('student.grades');
});

// -------------------- Parent Routes --------------------
Route::prefix('parent')->middleware('auth:parent')->group(function () {
    Route::get('/dashboard', [ParentController::class, 'dashboard'])->name('parent.dashboard');
    Route::get('/child-progress', [ParentController::class, 'childProgress'])->name('parent.child_progress');
});
