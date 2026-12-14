<?php

use App\Http\Controllers\Api\SiaController;
use Illuminate\Support\Facades\Route;

Route::get('/jadwal', [SiaController::class, 'jadwal']);
Route::get('/krs/{nim}', [SiaController::class, 'krs']);
