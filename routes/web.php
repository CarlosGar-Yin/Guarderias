<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('personas',App\Http\Controllers\PersonaController::class);
Route::resource('parentescos',App\Http\Controllers\ParentescoController::class);
Route::resource('familiares',App\Http\Controllers\FamiliarController::class);
Route::resource('ninios',App\Http\Controllers\NinioController::class);
Route::resource('centros',App\Http\Controllers\CentroController::class);
Route::resource('ingredientes',App\Http\Controllers\IngredienteController::class);
Route::resource('platos',App\Http\Controllers\PlatoController::class);
Route::resource('menus',App\Http\Controllers\MenuController::class);