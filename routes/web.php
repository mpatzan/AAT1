<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\RepuestoController;

// Rutas básicas
Route::get('/', [HomeController::class, 'inicio'])->name('inicio');
Route::get('/contacto', [HomeController::class, 'contacto'])->name('contacto');
Route::get('/productos', [HomeController::class, 'productos'])->name('productos');

// Rutas de contacto
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.store');
Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos.index');
Route::get('/contactos/{contacto}/edit', [ContactoController::class, 'edit'])->name('contactos.edit');
Route::put('/contactos/{contacto}', [ContactoController::class, 'update'])->name('contactos.update');
Route::delete('/contactos/{contacto}', [ContactoController::class, 'destroy'])->name('contactos.destroy');

// Rutas de repuestos
Route::resource('repuestos', RepuestoController::class);