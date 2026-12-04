@extends('layouts.app')

@section('titulo', 'archivos')

@section('contenido')

 <section class="contenido-vista">

    <div class="vista-header">

        <div>
            <h2>Administración de archivos</h2>
            <p>Gestiona todos los archivos adjuntos de proyectos y tareas</p>
        </div>

        <button type="button">
            + Nuevo archivo
        </button>

    </div>


    @foreach ($archivos as $archivo)
                <li>{{ $archivo }}</li>
    
    @endforeach

    

@endsection