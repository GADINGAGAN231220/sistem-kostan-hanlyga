<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KostanController;

Route::get('/', [KostanController::class, 'index'])
    ->name('kostan.index');

Route::get('/kostan/{id}/penghuni', [KostanController::class, 'penghuni'])
    ->name('kostan.penghuni');