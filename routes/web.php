<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'index'])
    ->name('mahasiswa.form');

Route::post('/simpan', [MahasiswaController::class, 'simpan'])
    ->name('mahasiswa.simpan');

Route::get('/hasil', [MahasiswaController::class, 'hasil'])
    ->name('mahasiswa.hasil');
