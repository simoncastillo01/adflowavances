<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    

    <title>@yield('titulo') adflow</title>

</head>

<body>

    <header>
<h1>{{ $nombreProyecto ?? 'AdFlow' }}</h1>
        <nav aria-label="Navegación principal">
            <a href="/inicio">Inicio</a>
            <a href="/proyectos">Proyectos</a>
            <a href="/tareas">Tareas</a>
            <a href="/clientes">Clientes</a>
            <a href="/usuarios">Usuarios</a>
            <a href="/archivos">Archivos</a>
            <a href="/configuracion">Configuración</a>
        </nav>
    </header>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>Proyecto formativo de desarrollo web-AdFlow</p>
    </footer>

</body>
</html>