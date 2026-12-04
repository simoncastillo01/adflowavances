@extends('layouts.app')

@section('titulo', 'Dashboard')

@section('contenido')

<section class="dashboard">

    <div class="dashboard-header">

        <div>
            <h2>Dashboard</h2>
            <p>Bienvenido de nuevo. Aquí está tu resumen de hoy.</p>
        </div>

        <button type="button">
            + Nuevo proyecto
        </button>

    </div>

    <div class="contenedor-cards">

        @foreach ($modulos as $modulo)

            <div class="card">

                <div class="card-icono">
                    {{ $modulo['icono'] }}
                </div>

                <h3>{{ $modulo['cantidad'] }}</h3>

                <p>{{ $modulo['nombre'] }}</p>

            </div>

        @endforeach

    </div>

</section>

@endsection