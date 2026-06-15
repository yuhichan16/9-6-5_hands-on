<?php

use Illuminate\Support\Facades\Route;

// ルーティング
Route::get('/register', [UserController::class, 'create'])->name('register.create');
Route::post('/register', [UserController::class, 'store'])->name('register.store');
