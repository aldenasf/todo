<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/hello", function () {
    return "Hello from route";
});

Route::prefix("todo")->group(function () {
    Route::get("/", function () {
        return "Hello from todo";
    });
});
