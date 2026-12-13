@extends('layouts.app')

@section('titulo', "Iniciar Sesión - Eliel's Barber")

@section('contenido')
<div style="max-width: 500px; margin: 3.5rem auto; padding: 0 1.5rem;">
    <span style="display: inline-flex; align-items: center; gap: 0.6rem; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.16em; margin-bottom: 0.65rem;">
        — IDENTIFICACIÓN
    </span>
    <h1 style="font-size: clamp(2.1rem, 5vw, 3.2rem); line-height: 0.95; margin-bottom: 1.75rem;">
        ENTRA A TU <span style="display: block; font-weight: 400; font-style: italic;">CUENTA.</span>
    </h1>

    <div style="background: var(--white); border: var(--border-hard); box-shadow: 6px 6px 0 var(--ink-black); padding: 2rem;">
        <p style="font-size: 0.95rem; color: var(--ink-muted); margin-bottom: 1.5rem;">
            Inicia sesión con tu cuenta de Google para agendar tus citas, apartar productos y revisar tu cuenta unificada en sucursal.
        </p>

        <a href="{{ route('google.login') }}" class="eb-cta-lime" style="display: flex; justify-content: center; align-items: center; gap: 0.65rem; width: 100%; padding: 0.95rem 1.25rem; font-size: 0.85rem; text-align: center;">
            CONTINUAR CON GOOGLE ↗
        </a>
    </div>
</div>
@endsection
