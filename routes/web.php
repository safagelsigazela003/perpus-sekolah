<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/', [SiswaController::class, 'index']);
Route::post('/ajukan', [SiswaController::class, 'store']);
Route::get('/cek-status', [SiswaController::class, 'cekStatus']);