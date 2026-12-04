@extends('layouts.app')

@section('titulo', 'Proyectos')

@section('contenido')
    <h2>Administración de proyectos</h2>
    
    @foreach ($proyectos as $proyecto)
                <li>{{ $proyecto }}</li>
    
    @endforeach

    <button type="button">Agregar Proyecto</button>


@endsection