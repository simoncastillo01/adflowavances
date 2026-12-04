<?php

use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\proyectoscontroller;
use App\Http\Controllers\TareasController;
use App\Http\Controllers\ClientesController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\ArchivosController;
use App\Http\Controllers\ConfiguracionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', [InicioController::class, 'index']);

Route::get('/proyectos', [ProyectosController::class, 'index']);

Route::get('/tareas', [TareasController::class, 'index']);



Route::get('/clientes', [ClientesController::class, 'index']);

Route::get('/usuarios', [UsuariosController::class, 'index']);
Route::get('/archivos', [ArchivosController::class, 'index']);

Route::get('/configuracion', [ConfiguracionController::class, 'index']);    