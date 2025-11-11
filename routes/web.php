<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;

Route::get('/', HomeController::class);
Route::get('/about', AboutController::class);
Route::get('/articles/{id}', ArticleController::class);
Route::get('/greeting', function () {
    return view('hello', ['name' => 'Ara']); // Gantilah "Ara" dengan nama Anda
});
