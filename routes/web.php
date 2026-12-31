<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::controller(TodoController::class)->prefix("todo")->group(function () {
    Route::get("/create", 'create');
});

Route::fallback(function () {
    return "404 NOT FOUND";
});
