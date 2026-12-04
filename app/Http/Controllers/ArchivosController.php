<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArchivosController extends Controller
{
    public function index()
    {
        $archivos = [
            'Archivo 1',
            'Archivo 2',
            'Archivo 3',
            'Archivo 4',
            'Archivo 5',
        ];

        return view('archivos', compact('archivos'));
    }
}
