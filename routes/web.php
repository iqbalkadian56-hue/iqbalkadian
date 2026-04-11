<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;

Route::get('/', [PlayerController::class, 'index'])->name('players.index');
Route::resource('players', PlayerController::class);
