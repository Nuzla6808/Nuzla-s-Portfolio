<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/projects/uxui', [PortfolioController::class, 'projectsUxui'])->name('projects.uxui');
Route::get('/projects/frontend-developer', [PortfolioController::class, 'projectsFrontendDeveloper'])->name('projects.frontend');

