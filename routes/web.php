<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("todo")->group(function () {
    Route::view("/create", 'todo.create');
    Route::post("/add", [TodoController::class, 'add']);
});

Route::fallback(function () {
    return "404 NOT FOUND";
});
