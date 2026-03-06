<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventosController;
use App\Http\Controllers\ArtistasController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::controller(EventosController::class)->group(function () {
    Route::get('/eventos', 'index')->name('eventos.index');
    Route::get('/eventos/{id}', 'show')->whereNumber('id')->name('eventos.show');
});
Route::get('/artistas', [ArtistasController::class, 'index'])->name('artistas.index');