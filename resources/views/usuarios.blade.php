@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
    <h2>Administración de usuarios</h2>

     @foreach ($usuarios as $usuario)
                <li>{{ $usuario }}</li>
    
    @endforeach

    <button type="button">Agregar Usuario</button>

    
@endsection