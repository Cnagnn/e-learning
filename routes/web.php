<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LessonVideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:student,admin'])->group(function (): void {
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

    Route::get('/courses/{course:slug}', [CourseController::class, 'show'])
        ->name('courses.show');

    Route::get('/courses/{course:slug}/lessons/{lesson}', [LessonController::class, 'show'])
        ->scopeBindings()
        ->name('courses.lessons.show');
});

Route::get('/lessons/{lesson}/video', LessonVideoController::class)
    ->middleware('auth')
    ->name('lessons.video');
