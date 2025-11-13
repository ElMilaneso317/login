@extends('layouts.main')

@section('titulo_pagina', 'Login de usuario')

@section('contenido')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h3 class="text-center mb-3">Iniciar Sesión</h3>

                    @if ($errors->any())
                        <div class="alert alert-danger text-center">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('logear') }}" method="post">
                        @csrf

                        <label for="email" class="form-label">Correo</label>
                        <input type="email" class="form-control" name="email" required>

                        <label for="password" class="form-label mt-3">Contraseña</label>
                        <input type="password" class="form-control" name="password" required>

                        <button class="btn btn-primary w-100 mt-4">Entrar</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
