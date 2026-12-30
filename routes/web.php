<?php

use App\Http\Controllers\ExampleInokableController;
use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get("/hello", function () {
//     return view("hello");
// });

Route::view("hello", 'hello');

Route::controller(TodoController::class)->prefix("todo")->group(function () {
    Route::get("/", 'index');
    Route::get("/add", 'add');
    Route::get("/{id}", 'show');
});

Route::get("/asdasd", ExampleInokableController::class);

Route::fallback(function () {
    return "404 NOT FOUND";
});
