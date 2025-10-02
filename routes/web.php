<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');

Route::get('/veiculos', [SiteController::class, 'veiculos'])->name('veiculos');

Route::get('/sobre', [SiteController::class, 'sobre'])->name('sobre');

Route::get('/contato', [SiteController::class, 'contato'])->name('contato');
