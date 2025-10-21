<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AcercaController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\EmpadronamientoController;
use App\Http\Controllers\InicioController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', InicioController::class)->name('inicio');
Route::get('/acerca', AcercaController::class)->name('acerca');

Route::get('/empadronamiento', [EmpadronamientoController::class, 'crear'])->name('empadronamiento.crear');
Route::post('/empadronamiento', [EmpadronamientoController::class, 'guardar'])->name('empadronamiento.guardar');

Route::get('/administrador/ingresar', [AdministradorController::class, 'formularioIngreso'])->name('administrador.ingresar');
Route::post('/administrador/ingresar', [AdministradorController::class, 'autenticar'])->name('administrador.autenticar');
Route::post('/administrador/cerrar-sesion', [AdministradorController::class, 'cerrarSesion'])->name('administrador.cerrarSesion');

Route::middleware('admin')->group(function () {
    Route::get('/administrador/usuarios', [AdministradorController::class, 'listarUsuarios'])->name('administrador.usuarios.index');
    Route::get('/administrador/usuarios/{usuario}/editar', [AdministradorController::class, 'editar'])->name('administrador.usuarios.editar');
    Route::put('/administrador/usuarios/{usuario}', [AdministradorController::class, 'actualizar'])->name('administrador.usuarios.actualizar');
    Route::delete('/administrador/usuarios/{usuario}', [AdministradorController::class, 'eliminar'])->name('administrador.usuarios.eliminar');
    Route::patch('/administrador/usuarios/{usuario}/restaurar', [AdministradorController::class, 'restaurar'])->name('administrador.usuarios.restaurar');
    Route::delete('/administrador/usuarios/{usuario}/borrar', [AdministradorController::class, 'borrar'])->name('administrador.usuarios.borrar');
    Route::get('/administrador/usuarios/exportar', [AdministradorController::class, 'exportarCsv'])->name('administrador.usuarios.exportar');
});