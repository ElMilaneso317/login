<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo_pagina')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

    <!-- NAVBAR NUEVA -->
    <nav class="navbar navbar-dark" style="background: rgba(0,0,0,0.85); padding: 10px 20px;">

        <span class="navbar-brand mb-0 h1 fw-bold">
            Mi App
        </span>

        <div class="d-flex align-items-center">

            @auth
                <a href="{{ route('usuarios') }}" 
                class="text-white me-4 fw-semibold" 
                style="text-decoration: none;">
                    usuarios
                </a>

                <a href="{{ route('logout') }}" 
                class="btn btn-danger btn-sm px-3">
                    Salir
                </a>
            @endauth

        </div>

    </nav>
    <!-- FIN NAVBAR -->


    <div>
        @yield('contenido')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
