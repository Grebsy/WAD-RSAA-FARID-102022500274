<?php

use App\Http\Controllers\MesinController;

// Mengarahkan root URL langsung ke halaman indeks mesin
Route::get('/', [MesinController::class, 'index']);

// Resource route otomatis membuat route untuk index, create, store, edit, update, dan destroy
Route::resource('mesin', MesinController::class);