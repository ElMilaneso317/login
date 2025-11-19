@extends('layouts.main')

@section('titulo_pagina', 'home de usuario')

@section('contenido')

<style>
body {
    background: url('/img/cateyes.jpg') no-repeat center center fixed;
    background-size: cover;
}
</style>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h2>Bienvenido</h2>
        </div>
    </div>
</div>

@endsection
