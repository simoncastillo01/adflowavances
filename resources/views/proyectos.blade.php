@extends('layouts.app')

@section('titulo', 'Proyectos')

@section('contenido')

<section class="contenido-vista">
<div class="vista-header">

    <div>
        <h2>Administración de proyectos</h2>
        <p>Gestiona los proyectos de tu agencia.</p>
    </div>

    <button type="button">
       + Nuevo proyecto
    </button>

</div>

    <div class="contenedor-cards">

        @foreach ($proyectos as $proyecto)

            <div class="card-proyecto">

                <h3>{{ $proyecto['nombre'] }}</h3>

                <p class="empresa">
                    {{ $proyecto['empresa'] }}
                </p>

                <span class="estado
 @if ($proyecto['estado'] == 'Planeación')
        estado-planeacion
    @elseif ($proyecto['estado'] == 'En progreso')
        estado-progreso
    @elseif ($proyecto['estado'] == 'Completado')
        estado-completado
        @elseif ($proyecto['estado'] == 'Cancelado')
        estado-completado
    @endif
">
    {{ $proyecto['estado'] }}
</span>

                <div class="progreso-info">
                    <span>Progreso</span>
                    <strong>{{ $proyecto['progreso'] }}%</strong>
                </div>

                <div class="barra-progreso">
                    <div class="progreso"
                         style="width: {{ $proyecto['progreso'] }}%">
                    </div>
                </div>

                <p class="fecha">
                    Fecha límite: {{ $proyecto['fecha'] }}
                </p>

            </div>

        @endforeach

    </div>

</section>

@endsection