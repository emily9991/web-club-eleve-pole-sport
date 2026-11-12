<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'inicio')->name('inicio');
Route::view('/atletas', 'atletas')->name('atletas');
Route::view('/eventos', 'eventos')->name('eventos');
Route::view('/galeria', 'galeria')->name('galeria');
Route::view('/contacto', 'contacto')->name('contacto');
