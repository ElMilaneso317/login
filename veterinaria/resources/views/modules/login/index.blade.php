@extends('layouts.main')

@section('titulo_pagina', 'login de usuario')

@section('contenido')

<style>
body {
    background: url('/img/angrycat.jpg') no-repeat center center fixed;
    background-size: cover;
}
</style>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">

                    <h2 class="mb-4">login de usuario</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('logear') }}" method="post">
                        @csrf

                        <label class="form-label">correo</label>
                        <input type="email" class="form-control" name="email" required>

                        <label class="form-label mt-3">password</label>
                        <input type="password" class="form-control" name="password" required>

                        <button class="btn btn-primary mt-4">entrar</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
