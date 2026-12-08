<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Здесь регистрируются маршруты веб-интерфейса: вход/выход и работа
| с задачами. Все маршруты задач доступны только аутентифицированным
| пользователям.
|
*/

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::redirect('/', '/tasks');

Route::middleware('auth')->group(function (): void {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

    Route::post('/tasks', [TaskController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('tasks.store');

    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
});
