@extends('layouts.main')

@section('titulo_pagina', 'Home')

@section('contenido')
<div class="container">
    <div class="row">
        <div class="col">

            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h2>Bienvenido, {{ Auth::user()->name }}</h2>

                    <p class="mt-3">
                        Has iniciado sesión correctamente.
                    </p>

                    <a href="{{ route('logout') }}" class="btn btn-danger mt-3">Cerrar sesión</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
