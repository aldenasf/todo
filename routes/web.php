<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get("/hello", function () {
//     return view("hello");
// });

Route::view("hello", 'hello');

Route::prefix("todo")->group(function () {
    Route::get("/", function () {
        return "Hello from todo";
    });

    // use {id?} for optional
    Route::get("/{id}", function ($id) {
        return "GET " . $id;
    });
});

Route::fallback(function () {
    return "404 NOT FOUND";
});
