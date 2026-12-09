<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\DiariesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/why', function () {
    return view('why');
});

Route::get('/wordle', function () {
    return view('wordle');
});

Route::get('/todos',
    [ToDoController::class, 'index']
);

Route::get('/diaries', 
    [DiariesController::class, 'index']
);

Route::post('/todos', 
    [ToDoController::class, 'store']
);

Route::get('/todos/create', 
    [ToDoController::class, 'create']
);

Route::get('/diaries/create', 
    [DiariesController::class, 'create']
);

Route::post('/diaries', 
    [DiariesController::class, 'store']
);
Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit']);

Route::put('/todos/{todo}', [ToDoController::class, 'update']);

Route::get('/todos/{todo}', 
    [ToDoController::class, 'show']
);

Route::get('/diaries/{diary}', 
    [DiariesController::class, 'show']
);

