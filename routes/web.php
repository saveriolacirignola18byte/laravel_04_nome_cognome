<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class, 'home'])->name('homepage');

Route::get('/articoli', [ArticleController::class, 'index'])->name('articoli.index');

Route::get('/articoli/{id}', [ArticleController::class, 'show'])
    ->whereNumber('id')
    ->name('articoli.show');
