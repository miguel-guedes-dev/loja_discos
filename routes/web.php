<?php

use App\Http\Controllers\ArtistaController;
use App\Http\Controllers\DiscoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DiscoController::class, 'index'])->name('discos.index');

Route::get('/discos/{disco}', [DiscoController::class, 'show'])->whereNumber('disco')->name('discos.show');

Route::get('/artistas/{artista}', [ArtistaController::class, 'show'])->whereNumber('artista')->name('artistas.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});