<?php

use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/articoli', [BlogController::class, 'index'])->name('articles.index');
Route::get('/articoli/{id}', [BlogController::class, 'show'])
    ->whereNumber('id')
    ->name('articles.show');
