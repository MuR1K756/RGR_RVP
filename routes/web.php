<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Импортируем  контроллеры (без этого будет ошибка Class not found)
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\TrainingController;

// Главная страница
Route::get('/', function () {
    return view('welcome');
});

// Дэшборд (появляется после логина)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Группа маршрутов, доступная ТОЛЬКО авторизованным юзерам
Route::middleware('auth')->group(function () {
    
    // Стандартные роуты профиля (от Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    // Route::resource создает сразу 7 маршрутов: index, create, store, show, edit, update, destroy

    // 1. Игроки
    Route::resource('players', PlayerController::class);

    // 2. Тренеры
    Route::resource('coaches', CoachController::class);

    // 3. Матчи
    Route::resource('games', GameController::class);

    // 4. Тренировки
    Route::resource('trainings', TrainingController::class);
});

// Подключение маршрутов авторизации (login, register и т.д.)
require __DIR__.'/auth.php';