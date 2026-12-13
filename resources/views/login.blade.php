@extends('layouts.app')

@section('titulo', "Iniciar Sesión - Eliel's Barber")
@section('subtitulo', 'Acceso para clientes y administración de sucursal')

@section('contenido')
    <section>
        <h2>Acceso rápido para clientes</h2>
        <p>Inicia sesión con tu cuenta de Google para agendar tus citas y gestionar tus pedidos:</p>
        <p>
            <a href="{{ route('google.login') }}" style="display: inline-block; padding: 0.75rem 1.25rem; background: #fff; color: #000; border: 3px solid #000; box-shadow: 4px 4px 0 #000; font-weight: 700; text-decoration: none; text-transform: uppercase;">
                Continuar con Google
            </a>
        </p>

        <hr style="margin: 2rem 0; border: 2px solid #000;">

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
