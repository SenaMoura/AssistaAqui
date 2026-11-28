<?php

use App\Http\Controllers\AssistirController;
use App\Http\Controllers\CatalogoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');

Route::get('/assistir/{titulo}/{episodio?}', [AssistirController::class, 'show'])
    ->scopeBindings()
    ->name('assistir');
