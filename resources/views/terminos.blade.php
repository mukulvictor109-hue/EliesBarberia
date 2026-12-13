@extends('layouts.app')

@section('titulo', "Términos y Condiciones - Eliel's Barber")

@section('contenido')
<style>
    .eb-terms-wrap {
        max-width: 960px;
        margin: 0 auto;
        padding: 3rem 1.5rem 4.5rem;
    }

    .eb-terms-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        margin-bottom: 0.65rem;
    }

    .eb-terms-kicker::before {
        content: "";
        width: 22px;
        height: 2px;
        background: var(--ink-black);
    }

    .eb-terms-title {
        font-size: clamp(2.1rem, 5vw, 3.4rem);
        line-height: 0.95;
        margin-bottom: 1.75rem;
    }

    .eb-terms-title span {
        display: block;
        font-weight: 400;
        font-style: italic;
    }

    .eb-terms-card {
        background: var(--white);
        border: var(--border-hard);
        box-shadow: 6px 6px 0 var(--ink-black);
        padding: 2rem;
    }

    .eb-terms-block {
        padding-bottom: 1.35rem;
        margin-bottom: 1.35rem;
        border-bottom: 1px solid #d6d4cc;
    }

    .eb-terms-block:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: none;
    }

    .eb-terms-block h2 {
        font-size: 1.15rem;
        margin-bottom: 0.45rem;
    }

    .eb-terms-block p {
        font-size: 0.94rem;
        color: var(--ink-muted);
        margin: 0;
    }

    .eb-terms-accept-box {
        margin-top: 1.75rem;
        padding: 1.35rem;
        background: var(--bg-stone);
        border: var(--border-hard);
    }
</style>

@php
    $esAdminTerminos = auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->email === 'admin@elielsbarber.com');
@endphp

<div class="eb-terms-wrap">
    <span class="eb-terms-kicker">POLÍTICAS DE SERVICIO</span>
    <h1 class="eb-terms-title">TÉRMINOS Y <span>CONDICIONES.</span></h1>

    <div class="eb-terms-card">
        <div class="eb-terms-block">
            <h2>1. Reservación de Citas y Límite Activo</h2>
            <p>
                Las citas están sujetas a disponibilidad de horario y del barbero seleccionado. Para evitar la saturación de la agenda y garantizar atención puntual a todos los clientes, cada cuenta puede mantener hasta <strong>3 citas activas simultáneas</strong> (pendientes o confirmadas). Se recomienda llegar unos minutos antes de la hora programada.
            </p>
        </div>

        <div class="eb-terms-block">
            <h2>2. Apartado y Disponibilidad de Productos</h2>
            <p>
                Los productos agregados a la bolsa y confirmados como apartado no realizan cobros en línea; el pago se liquida directamente en sucursal al momento de recogerlos. Las unidades mostradas en el catálogo reflejan las existencias disponibles en tienda y se reservan al confirmar el pedido.
            </p>
        </div>

        <div class="eb-terms-block">
            <h2>3. Cuenta de Usuario y Datos de Contacto</h2>
            <p>
                El cliente es responsable del uso de su cuenta autentificada y de mantener actualizado su número de WhatsApp de 10 dígitos para el seguimiento de sus citas y apartados. El acceso administrativo está restringido exclusivamente a personal autorizado.
            </p>
        </div>

        <div class="eb-terms-block">
            <h2>4. Cookies y Seguridad de Sesión</h2>
            <p>
                El sitio utiliza cookies técnicas esenciales para mantener la sesión activa, proteger los formularios y conservar la bolsa de apartados durante la navegación, conforme al aviso de cookies mostrado en la plataforma.
            </p>
        </div>

        <div class="eb-terms-block">
            <h2>5. Cambios o Cancelaciones</h2>
            <p>
                Si no podrás asistir a tu cita o recoger un producto apartado, notifícalo con anticipación para liberar el horario o las existencias para otros clientes.
            </p>
        </div>

        @auth
            @if (!$esAdminTerminos && is_null(auth()->user()->acepto_terminos_at))
                <div class="eb-terms-accept-box">
                    @if ($errors->any())
                        <p style="color: var(--coral); font-weight: 700; margin-bottom: 0.75rem;">
                            {{ $errors->first() }}
                        </p>
                    @endif

                    <form method="POST" action="{{ route('terminos.aceptar') }}">
                        @csrf
                        <label style="display: flex; align-items: flex-start; gap: 0.65rem; cursor: pointer; text-transform: none; font-size: 0.92rem; margin-bottom: 1rem;">
                            <input type="checkbox" name="acepto_terminos" value="1" required style="width: auto; margin-top: 0.25rem;">
                            <span>He leído y acepto los <strong>Términos y Condiciones</strong> de Eliel's Barber Shop (este aviso solo se solicita una vez en tu cuenta).</span>
                        </label>
                        <button type="submit" class="eb-cta-lime">ACEPTAR Y CONTINUAR ↗</button>
                    </form>
                </div>
            @elseif (!$esAdminTerminos)
                <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <span class="duracion">
                        ACEPTADOS EL {{ \Carbon\Carbon::parse(auth()->user()->acepto_terminos_at)->format('d/m/Y') }}
                    </span>
                    <a href="{{ route('inicio') }}" class="eb-cta-lime">VOLVER AL INICIO ↗</a>
                </div>
            @else
                <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <span style="font-size: 0.78rem; color: var(--ink-muted); font-weight: 700; text-transform: uppercase;">
                        Eliel's Barber Shop · Vista Administrativa
                    </span>
                    <a href="{{ route('admin') }}" class="eb-cta-lime">VOLVER AL PANEL ADMIN ↗</a>
                </div>
            @endif
        @else
            <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <span style="font-size: 0.78rem; color: var(--ink-muted); font-weight: 700; text-transform: uppercase;">
                    Eliel's Barber Shop · Última actualización: {{ date('Y') }}
                </span>
                <a href="{{ route('inicio') }}" class="eb-cta-lime">VOLVER AL INICIO ↗</a>
            </div>
        @endauth
    </div>
</div>
@endsection
