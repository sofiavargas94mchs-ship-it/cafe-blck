<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Cuando alguien entra a "/", Laravel llama a HomeController@index
// El nombre ('inicio') permite generar enlaces sin escribir la URL a mano
Route::get('/', [HomeController::class, 'index'])->name('inicio');