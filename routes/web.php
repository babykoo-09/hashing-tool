<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HashController;

Route::get('/', [HashController::class, 'index']);
Route::post('/hash', [HashController::class, 'hash']);
Route::post('/compare', [HashController::class, 'compare']);

