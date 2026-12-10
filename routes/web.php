<?php

use App\Http\Controllers\DiariesController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\ToDoController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/why', 'why');
Route::get('/wordle', fn () => view('wordle'));

// Authentication routes i think
Route::middleware('guest')->group(function () {
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
});

Route::get('/todos', [ToDoController::class, 'index']);
Route::post('/todos', [ToDoController::class, 'store']);
Route::get('/todos/create', [ToDoController::class, 'create']);
Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit']);
Route::put('/todos/{todo}', [ToDoController::class, 'update']);
Route::get('/todos/{todo}', [ToDoController::class, 'show']);

Route::get('/diaries', [DiariesController::class, 'index']);
Route::get('/diaries/create', [DiariesController::class, 'create']);
Route::post('/diaries', [DiariesController::class, 'store']);
Route::get('/diaries/{diary}', [DiariesController::class, 'show']);
// es gribu nosauties brooooooo

