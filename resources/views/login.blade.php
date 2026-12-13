@extends('layouts.app')

@section('titulo', "Iniciar Sesión - Eliel's Barber")

@section('contenido')
@php
    $mostrarTabAdmin = $errors->any() || old('email');
@endphp

<style>
    .eb-auth-wrap {
        max-width: 540px;
        margin: 0 auto;
        padding: 3.5rem 1.5rem 4.5rem;
    }

    .eb-auth-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        margin-bottom: 0.65rem;
    }

    .eb-auth-kicker::before {
        content: "";
        width: 22px;
        height: 2px;
        background: var(--ink-black);
    }

    .eb-auth-title {
        font-size: clamp(2rem, 5vw, 3rem);
        line-height: 0.95;
        margin-bottom: 1.75rem;
    }

    .eb-auth-title span {
        display: block;
        font-weight: 400;
        font-style: italic;
    }

    .eb-auth-card {
        background: var(--white);
        border: var(--border-hard);
        box-shadow: 7px 7px 0 var(--ink-black);
        overflow: hidden;
    }

    .eb-auth-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-bottom: var(--border-hard);
        background: var(--bg-stone-dark);
    }

    .eb-auth-tab {
        padding: 1rem;
        border: none;
        background: transparent;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--ink-muted);
        cursor: pointer;
        transition: background-color 0.2s, color 0.2s;
    }

    .eb-auth-tab:first-child {
        border-right: var(--border-hard);
    }

    .eb-auth-tab.active {
        background: var(--ink-black);
        color: var(--lime);
    }

    .eb-auth-body {
        padding: 2rem;
    }

    .eb-auth-panel {
        display: none;
    }

    .eb-auth-panel.active {
        display: block;
    }

    .eb-google-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        width: 100%;
        padding: 0.95rem 1.25rem;
        background: var(--ink-black);
        color: var(--white);
        border: var(--border-hard);
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        text-decoration: none;
        transition: transform 0.15s, background-color 0.2s, color 0.2s;
    }

    .eb-google-btn:hover {
        background: var(--lime);
        color: var(--ink-black);
        transform: translate(-2px, -2px);
        box-shadow: 4px 4px 0 var(--ink-black);
    }

    .eb-auth-perks {
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px dashed #bdbbb2;
        list-style: none;
        font-size: 0.85rem;
        color: var(--ink-muted);
    }

    .eb-auth-perks li {
        margin-bottom: 0.45rem;
    }

    .eb-auth-perks strong {
        color: var(--ink-black);
    }

    .eb-auth-field {
        margin-bottom: 1.25rem;
    }

    .eb-auth-field input {
        max-width: 100%;
    }

    .eb-auth-error {
        background: var(--coral);
        color: var(--white);
        border: var(--border-hard);
        padding: 0.75rem 1rem;
        margin-bottom: 1.25rem;
        font-size: 0.85rem;
        font-weight: 700;
    }
</style>

<div class="eb-auth-wrap">
    <span class="eb-auth-kicker">IDENTIFICACIÓN</span>
    <h1 class="eb-auth-title">ENTRA A TU <span>CUENTA.</span></h1>

    <div class="eb-auth-card">
        <div class="eb-auth-tabs" role="tablist">
            <button type="button" class="eb-auth-tab {{ !$mostrarTabAdmin ? 'active' : '' }}" id="tabBtnCliente" onclick="cambiarModoAcceso('cliente')">
                Soy Cliente
            </button>
            <button type="button" class="eb-auth-tab {{ $mostrarTabAdmin ? 'active' : '' }}" id="tabBtnAdmin" onclick="cambiarModoAcceso('admin')">
                Administración
            </button>
        </div>

        <div class="eb-auth-body">
            {{-- PANEL 1: ACCESO CLIENTES --}}
            <div class="eb-auth-panel {{ !$mostrarTabAdmin ? 'active' : '' }}" id="panelCliente">
                <p style="margin-bottom: 1.5rem; color: var(--ink-muted); font-size: 0.95rem;">
                    Inicia sesión en un clic con tu cuenta de Google para reservar tu silla y apartar productos en sucursal.
                </p>

                <a href="{{ route('google.login') }}" class="eb-google-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.6l3.1-3.1C17.3 1.7 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.6 2.8C6.1 7.2 8.8 5 12 5z"/>
                        <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.5H12v4.8h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.8z"/>
                        <path fill="#FBBC05" d="M5.2 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.6 7.4C.6 9.4 0 11.6 0 14s.6 4.6 1.6 6.6l3.6-2.8z"/>
                        <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.2 0-5.9-2.2-6.8-5.1l-3.6 2.8C3.5 19.8 7.4 23 12 23z"/>
                    </svg>
                    <span>Continuar con Google</span>
                </a>

                <ul class="eb-auth-perks">
                    <li><strong>✓ Sin contraseñas extra:</strong> Acceso directo y seguro.</li>
                    <li><strong>✓ Reserva rápida:</strong> Tus datos se autocompletan al agendar.</li>
                    <li><strong>✓ Apartados sin pago en línea:</strong> Liquida al recoger en tienda.</li>
                </ul>
            </div>

            {{-- PANEL 2: ACCESO PRIVADO ADMINISTRACIÓN --}}
            <div class="eb-auth-panel {{ $mostrarTabAdmin ? 'active' : '' }}" id="panelAdmin">
                <p style="margin-bottom: 1.25rem; color: var(--ink-muted); font-size: 0.9rem;">
                    Acceso exclusivo para personal autorizado de <strong>Eliel's Barber Shop</strong>.
                </p>

                @if ($errors->any())
                    <div class="eb-auth-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" autocomplete="off">
                    @csrf

                    <div class="eb-auth-field">
                        <label for="email">Correo institucional</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Ingresa tu correo">
                    </div>

                    <div class="eb-auth-field">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••••••">
                    </div>

                    <button type="submit" class="eb-cta-lime" style="width: 100%; justify-content: center;">
                        ACCEDER AL PANEL ↗
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function cambiarModoAcceso(modo) {
        const esAdmin = modo === 'admin';
        document.getElementById('tabBtnCliente').classList.toggle('active', !esAdmin);
        document.getElementById('tabBtnAdmin').classList.toggle('active', esAdmin);
        document.getElementById('panelCliente').classList.toggle('active', !esAdmin);
        document.getElementById('panelAdmin').classList.toggle('active', esAdmin);
    }
</script>
@endsection
