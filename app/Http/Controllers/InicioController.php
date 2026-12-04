<?php

namespace App\Http\Controllers;

class InicioController extends Controller
{
    public function index()
    {
        $nombreProyecto = 'AdFlow';

        $descripcion = 'Resumen general del sistema.';

        $modulos = [
            [
                'nombre' => 'Proyectos Activos',
                'cantidad' => 3,
                'icono' => 'P'
            ],
            [
                'nombre' => 'Tareas Pendientes',
                'cantidad' => 4,
                'icono' => 'T'
            ],
            [
                'nombre' => 'Clientes',
                'cantidad' => 10,
                'icono' => 'C'
            ],
            [
                'nombre' => 'Usuarios Activos',
                'cantidad' => 5,
                'icono' => 'U'
            ],
        ];

        return view('inicio', compact(
            'nombreProyecto',
            'descripcion',
            'modulos'
        ));
    }
}