<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KostanController;
use App\Http\Controllers\PenghuniController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get(
    '/',
    [KostanController::class, 'index']
)->name('kostan.index');


/*
|--------------------------------------------------------------------------
| DAFTAR PENGHUNI
|--------------------------------------------------------------------------
*/

Route::get(
    '/kostan/{id}/penghuni',
    [KostanController::class, 'penghuni']
)->name('kostan.penghuni');


/*
|--------------------------------------------------------------------------
| TAMBAH PENGHUNI
|--------------------------------------------------------------------------
*/

Route::get(
    '/kostan/{id_kostan}/penghuni/tambah',
    [PenghuniController::class, 'create']
)->name('penghuni.create');


Route::post(
    '/kostan/{id_kostan}/penghuni',
    [PenghuniController::class, 'store']
)->name('penghuni.store');