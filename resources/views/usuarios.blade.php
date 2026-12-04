@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')

   <section class="contenido-vista">

    <div class="vista-header">

        <div>
            <h2>Administración de usuarios</h2>
            <p>Gestiona la información de tus usuarios.</p>
        </div>

        <button type="button">
            + Nuevo usuario
        </button>

    </div>


     @foreach ($usuarios as $usuario)
                <li>{{ $usuario }}</li>
    
    @endforeach

   

    
@endsection