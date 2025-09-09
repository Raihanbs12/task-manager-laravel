<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserTaskController;

// Redirect root → ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ====================
// AUTH
// ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ====================
// ADMIN
// ====================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('projects', ProjectController::class);
    Route::resource('tasks', TaskController::class);
});

// ====================
// USER
// ====================
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserTaskController::class, 'index'])->name('user.dashboard');
    Route::get('/user/tasks/{task}/edit', [UserTaskController::class, 'edit'])->name('user.tasks.edit');
    Route::put('/user/tasks/{task}', [UserTaskController::class, 'update'])->name('user.tasks.update');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/profile', [\App\Http\Controllers\UserProfileController::class, 'edit'])->name('user.profile.edit');
    Route::post('/user/profile', [\App\Http\Controllers\UserProfileController::class, 'update'])->name('user.profile.update');
});




