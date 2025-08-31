<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaludoController;
use App\Http\Controllers\OperacionesController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;



Route::get('/', function () {
    return view('inicio');
});

Route::get('saludo', [SaludoController::class, 'saludar']);
Route::get('menu', [OperacionesController::class, 'menu']);
Route::get('inicio',[OperacionesController::class, 'inicio']);

Route::get('suma/{num1}/{num2}', [OperacionesController::class, 'sumar']);
Route::get('frmmultiplicar', [OperacionesController::class, 'frmmultiplicar']);
Route::post('tablamultiplicar', [OperacionesController::class, 'tablamultiplicar'])->name('tablamultiplicar.calcular');

Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica']);
Route::post('cuadratica', [OperacionesController::class, 'cuadratica'])->name('cuadratica.calcular');
// llamo la ruta de categoria
Route::get('categories', [CategoryController::class, 'index'])->name('category.index');
Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
Route::get('category/{category}', [CategoryController::class, 'show'])->name('category.show');
Route::put('category/{category}', [CategoryController::class, 'update'])->name('category.update');
Route::delete('category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
Route::get('category/{category}/editar', [CategoryController::class, 'edit'])->name('category.edit');

// creo una ruta para rolesR
Route::get('rols',[RolController::class,'index'])->name('roles.index');
Route::get('roles/create',[RolController::class,'create'])->name('roles.create');
Route::post('roles/store',[RolController::class,'store'])->name('roles.store');
Route::get('roles/{rol}',[RolController::class,'show'])->name('roles.show');
Route::put('roles/{rol}',[RolController::class,'update'])->name('roles.update');
Route::delete('roles/{rol}',[RolController::class,'destroy'])->name('roles.destroy');
Route::get('roles/{rol}/edit',[RolController::class,'edit'])->name('roles.edit');


// creo una ruta para profile
Route::get('profiles',[ProfileController::class,'index'])->name('profiles.index');
Route::get('profiles/create',[ProfileController::class,'create'])->name('profiles.create');
Route::post('profiles/store',[ProfileController::class,'store'])->name('profiles.store');
Route::get('profiles/{rol}',[ProfileController::class,'show'])->name('profiles.show');
Route::put('profiles/{rol}',[ProfileController::class,'update'])->name('profiles.update');
Route::delete('profiles/{rol}',[ProfileController::class,'destroy'])->name('profiles.destroy');
Route::get('profiles/{rol}/edit',[ProfileController::class,'edit'])->name('profiles.edit');

Route::get('posts',[PostController:: class,'index'])->name('posts.index');
Route::get('posts/create',[PostController::class,'create'])->name('posts.create');
Route::post('posts/store',[PostController::class,'store'])->name('posts.store');
Route::get('posts/{posts}',[PostController::class,'show'])->name('posts.show');
Route::put('posts/{posts}',[PostController::class,'update'])->name('posts.update');
Route::delete('posts/{posts}',[PostController::class,'destroy'])->name('posts.destroy');
Route::get('posts/{posts}/edit',[PostController::class,'edit'])->name('posts.edit');





