<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BlogController::class, 'index'])->name('homepage');
Route::get('/articoli', [ArticleController::class, 'index'])->name('articles');
Route::get('/articoli/{id}', [ArticleController::class, 'show'])->name('detail');
