<?php

use App\Http\Controllers\ContactoController;
use App\Http\Controllers\CategoriaController;
use Illuminate\Support\Facades\Route;

// Ruta principal para contactos
Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos.index');

// Rutas CRUD para contactos
Route::get('/contactos/create', [ContactoController::class, 'create'])->name('contactos.create');
Route::post('/contactos', [ContactoController::class, 'store'])->name('contactos.store');
Route::get('/contactos/{contacto}/edit', [ContactoController::class, 'edit'])->name('contactos.edit');
Route::put('/contactos/{contacto}', [ContactoController::class, 'update'])->name('contactos.update');
Route::delete('/contactos/{contacto}', [ContactoController::class, 'destroy'])->name('contactos.destroy');

// Rutas para categorías
Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
Route::get('/categorias/edit-list', [CategoriaController::class, 'editList'])->name('categorias.edit.list');
Route::get('/categorias/{id}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');
Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
Route::get('/categorias/delete-list', [CategoriaController::class, 'deleteList'])->name('categorias.delete.list');
Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
Route::get('/categorias/delete/{id}', [CategoriaController::class, 'delete'])->name('categorias.delete');
?>