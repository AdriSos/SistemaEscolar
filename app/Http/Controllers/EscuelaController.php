<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscuelaController extends Controller
{
    // Carga la página de configuración con carreras y turnos
    public function configuracion()
    {
        $carreras = DB::table('carreras')->get();
        $turnos = DB::table('turnos')->get();
        return view('catalogos', compact('carreras', 'turnos'));
    }

    // Procesa el cambio de Activo/Inactivo
    public function cambiarEstatus($tabla, $id, $estado)
    {
        // Validamos que la tabla sea una de las permitidas por seguridad
        $tablasPermitidas = ['carreras', 'turnos', 'grados'];
        if (in_array($tabla, $tablasPermitidas)) {
            DB::table($tabla)->where('id', $id)->update(['activo' => $estado]);
        }
        return back();
    }

    // Prepara los datos para el registro de grupos
    public function registroGrupos()
    {
        $carreras = DB::table('carreras')->where('activo', true)->get();
        $grados = DB::table('grados')->where('activo', true)->get();
        $turnos = DB::table('turnos')->where('activo', true)->get();
        return view('grupos.registro', compact('carreras', 'grados', 'turnos'));
    }
}
