<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function index()
    {
        $clientes = [
            'Cliente 1',
            'Cliente 2',
            'Cliente 3',
            'Cliente 4',
            'Cliente 5',
        ];

        return view('clientes', compact('clientes'));
    }
}
