<?php

use App\Http\Controllers\AtletaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\GaleriaController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('inicio');
Route::get('/atletas', [AtletaController::class, 'index'])->name('atletas');
Route::get('/atletas/{atleta:slug}', [AtletaController::class, 'show'])->name('atleta');
Route::get('/eventos', EventoController::class)->name('eventos');
Route::get('/galeria', GaleriaController::class)->name('galeria');
Route::get('/contacto', [ContactoController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contacto.enviar');

Route::view('/menu', 'menu')->name('menu');

Route::view('/acceso', 'acceso')->name('acceso');

Route::get('/eventos/{evento:slug}', [EventoController::class, 'show'])->name('evento');
Route::view('/disciplinas', 'disciplinas')->name('disciplinas');
Route::view('/como-afiliarte', 'como-afiliarte')->name('afiliarte');
Route::view('/menores', 'menores')->name('menores');
