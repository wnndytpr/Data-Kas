<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\BulanKasController;

// Halaman awal -> redirect ke siswa
Route::get('/', function () {
    return redirect()->route('siswas.index');
});

// Resource routes
Route::resource('siswas', SiswaController::class);
Route::resource('kas', KasController::class)
     ->parameters(['kas' => 'kas']);

Route::resource('bulankas', BulanKasController::class)
     ->parameters(['bulankas' => 'bulankas']);
