<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function index()
    {
        $clientes = [
        [
            'nombre' => 'adflow',
            'industria' => 'tecnología',
            'contacto_principal' => 'pepito perez',
            'cargo' => 'CEO',
            'gmail' => 'pepito.perez@gmail.com',
            'telefono' => '123456789',
            'ubicacion' => 'bogotá, colombia',
            'nota' => 'Cliente importante trabajo con ellos en varios proyectos',
            'icono' => 'AF'
        ],
         [
            'nombre' => 'surround',
            'industria' => 'publicidad',
            'contacto_principal' => 'sandra lopez',
            'cargo' => 'coordinadora de marketing',
            'gmail' => 'sandra.lopez@gmail.com',
            'telefono' => '987654321',
            'ubicacion' => 'bogotá, colombia',
            'nota' => 'Cliente importante trabajo con ellos en varios proyectos',
            'icono' => 'SL'
        ]
        ];

        return view('clientes', compact('clientes'));
    }
}
