@extends('layouts.app')

@section('titulo', "Acceso Administrador - Eliel's Barber")
@section('subtitulo', 'Panel privado de gestión de sucursal')

@section('contenido')
    <section>
        <h2>Iniciar Sesión (Administrador)</h2>

        @if ($errors->any())
            <aside role="alert">
                <strong>{{ $errors->first() }}</strong>
            </aside>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <fieldset>
                <legend>Credenciales de acceso</legend>

                <p>
                    <label for="email">Correo electrónico:</label><br>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="admin@elielsbarber.com">
                </p>

                <p>
                    <label for="password">Contraseña:</label><br>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </p>
            </fieldset>

            <p>
                <button type="submit">Entrar al Panel</button>
            </p>
        </form>
    </section>
@endsection
