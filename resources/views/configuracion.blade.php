@extends('layouts.app')

@section('titulo', 'Configuración')

@section('contenido')
    <h2>Configuración del sistema</h2>

     @foreach ($configuracion as $configuracion)
                <li>{{ $configuracion }}</li>
    
    @endforeach

    <button type="button">Guardar Configuración</button>
@endsection