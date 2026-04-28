<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Web - Santería Patula
|--------------------------------------------------------------------------
| Todas las rutas del sitio web de la Santería Patula.
| Cada ruta apunta a una vista dentro de resources/views/pages/.
|--------------------------------------------------------------------------
*/

// Página de Inicio
Route::get('/', function () {
    return view('pages.inicio');
})->name('inicio');

// Quiénes Somos
Route::get('/quienes-somos', function () {
    return view('pages.quienes-somos');
})->name('quienes-somos');

// Catálogo
Route::get('/catalogo', function () {
    return view('pages.catalogo');
})->name('catalogo');

// Comercialización
Route::get('/comercializacion', function () {
    return view('pages.comercializacion');
})->name('comercializacion');

// Contacto
Route::get('/contacto', function () {
    return view('pages.contacto');
})->name('contacto');

// Consultas
Route::get('/consultas', function () {
    return view('pages.consultas');
})->name('consultas');

// Términos y Condiciones
Route::get('/terminos', function () {
    return view('pages.terminos');
})->name('terminos');
