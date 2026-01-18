<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EVCarController;

Route::get('/', [EVCarController::class, 'index']);
Route::post('/save', [EVCarController::class, 'store']);
Route::get('/edit/{id}', [EVCarController::class, 'edit']);
Route::post('/update/{id}', [EVCarController::class, 'update']);
Route::get('/delete/{id}', [EVCarController::class, 'destroy']);