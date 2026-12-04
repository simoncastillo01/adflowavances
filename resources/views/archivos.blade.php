@extends('layouts.app')

@section('titulo', 'Archivos')

@section('contenido')
    <h2>Administración de archivos</h2>
     @foreach ($archivos as $archivo)
                <li>{{ $archivo }}</li>
    
    @endforeach

    <button type="button">Agregar Archivo</button>

@endsection
