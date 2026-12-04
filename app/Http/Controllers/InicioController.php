<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index()
    {
        $nombreProyecto = 'ADSO virtual';

        $descripcion = 'Sistema de administración de categorías.';

        $modulos = [
            'clientes',
            'archivos',
            'usuarios',
            'configuracion',
            'proyectos',
            'tareas',
            
        ];

        return view('inicio', compact(
            'nombreProyecto',
            'descripcion',
            'modulos'
        ));
    }
}