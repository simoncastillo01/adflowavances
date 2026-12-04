<?php

namespace App\Http\Controllers;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configuracion = [
            'Cambiar nombre',
            'Cambiar foto de perfil',
            'Cambiar contraseña',
            'Cambiar correo electrónico',
            'Preferencias de la cuenta',
        ];

        return view('configuracion', compact('configuracion'));
    }
}