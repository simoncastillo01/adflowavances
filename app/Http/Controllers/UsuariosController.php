<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios=[
            'usuario1',
            'usuario2',
            'usuario3',
            'usuario4',
            'usuario5',
        ];
        
        return view('usuarios', compact(
            'usuarios'
        ));
    }
}
