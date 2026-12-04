@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')

<section class="contenido-vista">

    <div class="vista-header">

        <div>
            <h2>Administración de clientes</h2>
            <p>Gestiona la información de tus clientes.</p>
        </div>

        <button type="button">
            + Nuevo cliente
        </button>

    </div>

    <div class="contenedor-cards">

        @foreach ($clientes as $cliente)

            <div class="card-cliente">

                <div class="encabezado-cliente">

                    <div class="card-icono">
                        {{ $cliente['icono'] }}
                    </div>

                    <div class="datos-cliente">
                        <h3>{{ $cliente['nombre'] }}</h3>
                        <p class="industria_cliente">{{ $cliente['industria'] }}</p>
                    </div>

                </div>

                <div class="info-contacto">
                    <p>{{ $cliente['contacto_principal'] }}</p>
                    <p>- {{ $cliente['cargo'] }}</p>
                </div>

                <p>{{ $cliente['gmail'] }}</p>

                <p>{{ $cliente['ubicacion'] }}</p>

            </div>

        @endforeach

    </div>

</section>

@endsection