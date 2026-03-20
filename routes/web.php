<?php

use App\Http\Controllers\HeroController;

// web.php
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/heroes', [HeroController::class, 'index'])->name('heroes.index');
Route::get('/heroes/{id}', [HeroController::class, 'show'])->name('heroes.show');
use App\Http\Controllers\HeroMailController;

Route::get('/become-hero', [HeroMailController::class, 'create'])->name('hero.form');
Route::post('/become-hero', [HeroMailController::class, 'send'])->name('hero.send');