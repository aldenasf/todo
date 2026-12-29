<?php

use App\Http\Controllers\ExampleInokableController;
use App\Http\Controllers\TodoRoutesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get("/hello", function () {
//     return view("hello");
// });

Route::view("hello", 'hello');

Route::controller(TodoRoutesController::class)->prefix("todo")->group(function () {
    Route::get("/", 'index');

    // use {id?} for optional
    // can also be written as:
    // Route::view("/{id}", 'todo.detail');
    Route::get("/{id}", 'detail');
});

Route::get("/asdasd", ExampleInokableController::class);

Route::fallback(function () {
    return "404 NOT FOUND";
});
