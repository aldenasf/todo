<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get("/hello", function () {
//     return view("hello");
// });

Route::view("hello", 'hello');

Route::prefix("todo")->group(function () {
    Route::get("/", [TodoController::class, 'index']);

    // use {id?} for optional
    // can also be written as:
    // Route::view("/{id}", 'todo.detail');
    Route::get("/{id}", [TodoController::class, 'detail']);
});

Route::fallback(function () {
    return "404 NOT FOUND";
});
