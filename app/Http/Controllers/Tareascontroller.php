<?php

namespace App\Http\Controllers;

class TareasController extends Controller
{
    public function index()
    {
        $tareas = [
            'Tarea 1',
            'Tarea 2',
            'Tarea 3',
            'Tarea 4',
            'Tarea 5',
        ];

        return view('tareas', compact('tareas'));
    }
}