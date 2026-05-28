<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TugasController;

Route::get('/', [TugasController::class, 'index']);

Route::post('/tugas', [TugasController::class, 'store']);

Route::put('/tugas/{id}/selesai', [TugasController::class, 'selesai']);

Route::delete('/tugas/{id}', [TugasController::class, 'destroy']);

Route::put('/tugas/{id}', [TugasController::class, 'update']);
