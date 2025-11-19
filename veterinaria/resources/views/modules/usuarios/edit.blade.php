@extends('layouts.main')

@section('titulo_pagina', 'Editar usuario')

@section('contenido')

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-body">
            <h3>Editar usuario</h3>

            <form action="{{ route('usuarios.update', $usuario->id) }}" method="post">
                @csrf

                <label class="form-label mt-2">Nombre</label>
                <input type="text" class="form-control" name="name" value="{{ $usuario->name }}">

                <label class="form-label mt-2">Correo</label>
                <input type="email" class="form-control" name="email" value="{{ $usuario->email }}">

                <label class="form-label mt-2">Nueva contraseña</label>
                <input type="password" class="form-control" name="password" placeholder="Opcional">

                <button class="btn btn-primary mt-3">Guardar</button>
            </form>

        </div>
    </div>

</div>

@endsection
