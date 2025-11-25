<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\SerieController;

// Dashboard
Route::get('/', [HomeController::class, 'index'])->name('home');

// CRUD Movies & Series
Route::resource('movies', MovieController::class);
Route::resource('series', SerieController::class);
