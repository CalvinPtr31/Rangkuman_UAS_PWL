<?php

use App\Http\Controllers\MatakuliahController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/matakuliah');
Route::resource('matakuliah', MatakuliahController::class)->except('show');
Route::view('/jadwal', 'jadwal')->name('jadwal'); // frontend integration: fetch ke /api/jadwal
