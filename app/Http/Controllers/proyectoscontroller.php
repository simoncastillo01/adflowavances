<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProyectosController extends Controller
{
    public function index()
    {
        $proyectos = [
            [
                'nombre' => 'Diseño de identidad visual',
                'empresa' => 'Marketing Solutions',
                'estado' => 'Cancelado',
                'progreso' => 65,
                'fecha' => '15 de diciembre de 2026'
            ],
            [
                'nombre' => 'Campaña publicitaria',
                'empresa' => 'Empresa Creativa',
                'estado' => 'Planeación',
                'progreso' => 20,
                'fecha' => '20 de diciembre de 2026'
            ],
            [
                'nombre' => 'Gestión de redes sociales',
                'empresa' => 'Nova Studio',
                'estado' => 'Completado',
                'progreso' => 100,
                'fecha' => '10 de diciembre de 2026'
            ]
        ];

        return view('proyectos', compact('proyectos'));
    }
}