@extends('layouts.app')

@section('titulo', 'Tareas')

@section('contenido')

<section class="contenido-vista">

    <div class="vista-header">

        <div>
            <h2>Administración de tareas</h2>
            <p>Gestiona las tareas de tu agencia.</p>
        </div>

        <button type="button">
            + Nueva tarea
        </button>

    </div>

    <ul>
        @foreach ($tareas as $tarea)
            <li>{{ $tarea }}</li>
        @endforeach
    </ul>

</section>

@endsection