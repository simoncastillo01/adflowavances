@extends('layouts.app')

@section('titulo', 'Configuración')

@section('contenido')

   <section class="contenido-vista">

    <div class="vista-header">

        <div>
            <h2>Configuración del sistema</h2>
            <p>Gestiona las opciones de configuración</p>
        </div>

        <button type="button-ajustes">
           guardar cambios
        </button>

    </div>



     @foreach ($configuracion as $configuracion)
                <li>{{ $configuracion }}</li>
    
    @endforeach

@endsection