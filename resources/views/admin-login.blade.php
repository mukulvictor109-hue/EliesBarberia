@extends('layouts.app')

@section('titulo', "Acceso Administrativo - Eliel's Barber")

@section('contenido')
<div style="max-width: 480px; margin: 3.5rem auto; padding: 0 1.5rem;">
    <div style="background: var(--white); border: var(--border-hard); box-shadow: 6px 6px 0 var(--ink-black); padding: 2rem;">
        <span style="display: inline-block; background: var(--ink-black); color: var(--lime); font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.14em; padding: 0.3rem 0.65rem; margin-bottom: 1rem;">
            ÁREA RESTRINGIDA · ADMINISTRACIÓN
        </span>
        <h1 style="font-size: 1.85rem; margin-bottom: 0.4rem;">PANEL DE CONTROL</h1>
        <p style="font-size: 0.88rem; color: var(--ink-muted); margin-bottom: 1.5rem;">
            Acceso exclusivo para personal autorizado de Eliel's Barber Shop.
        </p>

        @if ($errors->any())
            <aside role="alert" style="margin-bottom: 1.25rem; background: var(--coral); color: var(--white);">
                <strong>{{ $errors->first() }}</strong>
            </aside>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div style="margin-bottom: 1.1rem;">
                <label for="email">Correo de administrador:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Ingresa tu correo">
            </div>

            <div style="margin-bottom: 1.4rem;">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>

            <button type="submit" style="width: 100%; padding: 0.85rem;">
                ACCEDER AL PANEL ↗
            </button>
        </form>
    </div>
</div>
@endsection
