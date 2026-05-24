<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApotekController;

Route::get('/', [ApotekController::class, 'index']);
Route::get('/data', [ApotekController::class, 'data']);
Route::get('/saw', [ApotekController::class, 'saw']);
Route::get('/topsis', [ApotekController::class, 'topsis']);
Route::get('/ahp', [ApotekController::class, 'ahp']);

// CRUD Routes
Route::get('/create', [ApotekController::class, 'create']);
Route::post('/store', [ApotekController::class, 'store']);
Route::get('/edit/{id}', [ApotekController::class, 'edit']);
Route::post('/update/{id}', [ApotekController::class, 'update']);
Route::get('/delete/{id}', [ApotekController::class, 'delete']);