<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'form'])->name('form');
Route::post('/simpan', [MahasiswaController::class, 'simpan'])->name('simpan');
Route::get('/tampil', [MahasiswaController::class, 'tampil'])->name('tampil');