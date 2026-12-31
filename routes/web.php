<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("todo")->group(function () {
    Route::get("/", [TodoController::class, 'index']);
    Route::view("/create", 'todo.create');
    Route::post("/add", [TodoController::class, 'add']);
    Route::delete("/delete/{id}", [TodoController::class, 'delete']);
});

Route::fallback(function () {
    return "404 NOT FOUND";
});
