@extends ('layouts.main')

@section('contenido')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card-body">
                    <h2>login de usuario</h2>
                        <form action="" method="post">
                        <label for="email">correo</label>
                        <input type="email" class="form-control" name="email" id="email">
                        <label for="password">password</label>
                        <input type="password" class="form-control" name="password" id="password">
                        <button class="btn btn-primary mt-4">entrar</button>
                    <a href="{{ route('home') }}" class="btn btn-info mt-4" >registrate aqui</a>
                </form>
            </div>
        </div>
    </div>
@endsection