<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])
    ->name('home');

Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id') 
    //->where('id', '[0-9]+')
    ->name('games.show');

Route::view('/wishlist', 'wishlist')
    ->name('wishlist');

Route::view('/login', 'login')
    ->name('login');

Route::resource('games', GameController::class)
    ->except(['index', 'show']);





