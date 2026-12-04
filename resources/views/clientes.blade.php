@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
    <h2>Administración de clientes</h2>
    
     @foreach ($clientes as $cliente)
                <li>{{ $cliente }}</li>
    
    @endforeach

    <button type="button">Agregar Cliente</button>
@endsection