
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo') | AdFlow</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="app-container">

 
        <aside class="sidebar" id="sidebar">

            <div class="logo">
                <div class="logo-icon">AF</div>
                <h1>AdFlow</h1>
            </div>

            <nav class="menu">

    <span class="menu-titulo">PRINCIPAL</span>

    <a href="/inicio">Dashboard</a>
    <a href="/proyectos">Proyectos</a>
    <a href="/tareas">Tareas</a>

    <span class="menu-titulo">GESTIÓN</span>

    <a href="/clientes">Clientes</a>
    <a href="/archivos">Archivos</a>

    <span class="menu-titulo">SISTEMA</span>

    <a href="/usuarios">Usuarios</a>
    <a href="/configuracion">Ajustes</a>

</nav>

            <div class="sidebar-usuario">
                <div class="avatar">AA</div>

                <div>
                    <strong>admin adflow</strong>
                    <small>Administrador</small>
                </div>
            </div>

        </aside>


        <div class="contenido-principal">


            <header class="topbar">

             

                

            </header>


            <main class="contenido">
                @yield('contenido')
            </main>

        </div>

    </div>

    <script>
      
    </script>

</body>
</html>
