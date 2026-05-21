<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

// Static named routes (must be before catch-all)
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/works', [PortfolioController::class, 'worksIndex'])->name('works.index');
Route::get('/works/{slug}', [PortfolioController::class, 'worksShow'])->name('works.show');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/likes', [PortfolioController::class, 'likes'])->name('likes');

// Markdown pages (catch-all — must be last)
Route::get('/{slug}', [PortfolioController::class, 'page'])->name('page');
