<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('films', FilmController::class);

Route::controller(FilmController::class)->group(function () {
    Route::get('/films', 'index')->name('films.index');
    Route::get('/category/{slug}/films', 'index')->name('films.category');
});
