<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo_pagina')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tus estilos --}}
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">

</head>
<body class="bg-light">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-dark bg-dark px-3">
        <a class="navbar-brand" href="#">Mi App</a>

        @auth
            <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Salir</a>
        @endauth
    </nav>

    <main class="py-4">
        @yield('contenido')
    </main>

</body>
</html>
