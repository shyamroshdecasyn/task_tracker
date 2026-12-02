<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;
use App\Http\Controllers\AdmindashboardController;

Route::middleware('auth')->group(function () {
    

    Route::get('/hello', [TaskController::class, 'index'])
    ->name('tasks.index');

    Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])
    ->name('tasks.toggle');

    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('tasks.destroy');

    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->name('tasks.edit');

    Route::put('/tasks/{task}', [TaskController::class, 'update'])
    ->name('tasks.update');
});

Route::get('/register', [Authcontroller::class, 'showRegistrationForm'])
    ->name('register');

Route::post('/register', [Authcontroller::class, 'register'])
    ->name('register.store');

Route::get('/login', [Authcontroller::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [Authcontroller::class, 'login'])
    ->name('login.store');

Route::post('/logout', [Authcontroller::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
    });