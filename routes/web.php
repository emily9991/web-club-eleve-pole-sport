<?php

use App\Http\Controllers\AtletaController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\GaleriaController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/atletas', [AtletaController::class, 'index'])->name('atletas');
Route::get('/atletas/{atleta:slug}', [AtletaController::class, 'show'])->name('atleta');
Route::get('/eventos', EventoController::class)->name('eventos');
Route::get('/galeria', GaleriaController::class)->name('galeria');
Route::view('/contacto', 'contacto')->name('contacto');
