<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class proyectoscontroller extends Controller
{
    public function index()
    {
        $proyectos=[
            'proyecto1',
            'proyecto2',
            'proyecto3',
            'proyecto4',
            'proyecto5',
        ];
        
        return view('proyectos', compact(
            'proyectos'
        ));
    }
}
