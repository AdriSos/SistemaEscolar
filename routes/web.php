<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EscuelaController;

Route::get('/', function () {
    return view('menu');
});

// 2. Ruta de Configuración de Catálogos (Donde se ven las carreras)
Route::get('/configuracion', [EscuelaController::class, 'configuracion']);

// 3. Ruta para Activar/Inhabilitar (La que usan tus botones)
Route::get('/cambiar-estatus/{tabla}/{id}/{estado}', [EscuelaController::class, 'cambiarEstatus']);

// 4. Ruta para Registro de Grupos
Route::get('/registro-grupos', [EscuelaController::class, 'registroGrupos']);
