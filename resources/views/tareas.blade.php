@extends('layouts.app')

@section('titulo', 'Tareas')

@section('contenido')
    <h2>Administración de tareas</h2>
    @foreach ($tareas as $tarea)
                <li>{{ $tarea }}</li>
    
    @endforeach

    <button type="button">Agregar Tarea</button>

@endsection