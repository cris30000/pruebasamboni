<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaludoController;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('saludo', [SaludoController::class, 'saludar']);

Route::get('suma/{num1}/{num2}', [OperacionesController::class, 'sumar']);

Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica']);
Route::post('cuadratica', [OperacionesController::class, 'cuadratica'])->name('cudratica.calcular');
// llamo la ruta de categoria
Route::get('categories', [CategoryController::class, 'index'])->name('category.index');
Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
route::get('category/{category}', [CategoryController::class, 'update'])->name('category.update');    
Route::get('category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
route::get('category/{category}/editar', [CategoryController::class, 'edit'])->name('category.edit');


