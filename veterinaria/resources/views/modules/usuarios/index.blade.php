@extends ('layouts.main')

@section('titulo_pagina', 'Usuarios')

@section('contenido')

<style>
body {
    background: url('/img/catsmeme.jpg') no-repeat center center fixed;
    background-size: cover;
}
</style>

<div class="container mt-4">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Administración de Usuarios</h3>

            <table class="table table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Activo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>

                        <td>
                            <input type="checkbox" class="toggle-activo"
                                   data-id="{{ $usuario->id }}"
                                   {{ $usuario->activo ? 'checked' : '' }}>
                        </td>

                        <td>
                            <a href="{{ route('usuarios.edit', $usuario->id) }}"
                               class="btn btn-primary btn-sm">
                                Editar
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggles = document.querySelectorAll('.toggle-activo');

    toggles.forEach(toggle => {
        toggle.addEventListener('change', function () {
            const id = this.dataset.id;

            fetch(`/usuarios/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
        });
    });
});
</script>

@endsection
