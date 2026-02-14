<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategorieController;
use App\Models\Categorie;
use Illuminate\Support\Facades\Route;

Route::get('/', [ArticleController::class,'index'])->name('index');

Route::get('/article/archive',[ArticleController::class,'indexArchive'])->name('index.archive');

Route::resource('article',ArticleController::class);
Route::resource('categorie',CategorieController::class);

