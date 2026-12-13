@extends('layouts.app')

@section('titulo', "Mi Cuenta - Eliel's Barber")

@section('contenido')
@php
    $totalCitas = $citasActivas->sum(fn($c) => $c->servicio->precio ?? 0);
    $totalPedidos = $pedidosPendientes->sum('total');
    $totalUnificado = $totalCitas + $totalPedidos;
    $tieneTelefono = !empty(Auth::user()->telefono);
@endphp

<style>
    .eb-account-wrap {
        max-width: 1320px;
        margin: 0 auto;
        padding: 3rem 1.5rem 4.5rem;
    }

    .eb-account-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2.25rem;
    }

    .eb-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        margin-bottom: 0.65rem;
    }

    .eb-kicker::before {
        content: "";
        width: 22px;
        height: 2px;
        background: var(--ink-black);
    }

    .eb-title-xl {
        font-size: clamp(2.1rem, 5vw, 3.6rem);
        line-height: 0.95;
    }

    .eb-title-xl span {
        display: block;
        font-weight: 400;
        font-style: italic;
    }

    .eb-phone-card {
        background: {{ $tieneTelefono ? 'var(--white)' : 'var(--ink-black)' }};
        color: {{ $tieneTelefono ? 'var(--ink-black)' : 'var(--white)' }};
        border: var(--border-hard);
        box-shadow: 5px 5px 0 {{ $tieneTelefono ? 'var(--ink-black)' : 'var(--lime)' }};
        padding: 1.5rem;
        margin-bottom: 2.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.25rem;
    }

    .eb-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.25rem;
        margin-bottom: 2.5rem;
    }

    .eb-kpi-box {
        background: var(--white);
        border: var(--border-hard);
        padding: 1.4rem;
    }

    .eb-kpi-box.dark {
        background: var(--ink-black);
        color: var(--white);
        box-shadow: 6px 6px 0 var(--lime);
    }

    .eb-kpi-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--ink-muted);
        margin-bottom: 0.4rem;
    }

    .eb-kpi-box.dark .eb-kpi-label {
        color: var(--lime);
    }

    .eb-kpi-value {
        font-family: 'Archivo Black', sans-serif;
        font-size: 2rem;
        line-height: 1;
    }

    .eb-kpi-box.dark .eb-kpi-value {
        color: var(--lime);
    }

    .eb-account-cols {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.75rem;
        margin-bottom: 3rem;
    }

    .eb-panel-box {
        background: var(--white);
        border: var(--border-hard);
        padding: 1.65rem;
    }

    .eb-panel-box h2 {
        font-size: 1.35rem;
        padding-bottom: 0.75rem;
        margin-bottom: 1.25rem;
        border-bottom: var(--border-hard);
    }

    .eb-item-row {
        padding: 1rem;
        border: var(--border-hard);
        background: var(--bg-stone);
        margin-bottom: 0.9rem;
    }

    .eb-item-row:last-child {
        margin-bottom: 0;
    }

    .eb-item-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.4rem;
    }

    .eb-badge-gold {
        background: var(--lime);
        color: var(--ink-black);
        border: 1px solid var(--ink-black);
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.2rem 0.5rem;
    }

    @media (max-width: 860px) {
        .eb-account-cols {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="eb-account-wrap">
    <div class="eb-account-head">
        <div>
            <span class="eb-kicker">RESUMEN DE CLIENTE</span>
            <h1 class="eb-title-xl">MI CUENTA <span>UNIFICADA.</span></h1>
        </div>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <a href="{{ route('citas') }}" class="eb-cta-lime">AGENDAR CORTE ↗</a>
            <a href="{{ route('servicios') }}#productos" class="eb-bag-btn">VER PRODUCTOS</a>
        </div>
    </div>

    {{-- TELÉFONO / WHATSAPP DEL CLIENTE --}}
    <div class="eb-phone-card">
        <div style="max-width: 520px;">
            <span style="display: inline-block; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: {{ $tieneTelefono ? 'var(--ink-muted)' : 'var(--lime)' }}; margin-bottom: 0.25rem;">
                {{ $tieneTelefono ? 'CONTACTO REGISTRADO' : 'PASO RECOMENDADO · REGISTRA TU WHATSAPP' }}
            </span>
            <h3 style="font-size: 1.2rem; margin-bottom: 0.3rem;">
                {{ $tieneTelefono ? 'Tu número de contacto: ' . Auth::user()->telefono : 'Guarda tu número una sola vez' }}
            </h3>
            <p style="font-size: 0.88rem; margin: 0; color: {{ $tieneTelefono ? 'var(--ink-muted)' : '#d6d4cc' }};">
                Se rellenará automáticamente cada vez que agendes un corte o apartes productos en tienda.
            </p>
        </div>

        <form method="POST" action="{{ route('mi-cuenta.telefono') }}" style="display: flex; gap: 0.65rem; align-items: flex-end; flex-wrap: wrap;">
            @csrf
            <div>
                <label for="telefono" style="display: block; font-size: 0.7rem; margin-bottom: 0.25rem; color: {{ $tieneTelefono ? 'var(--ink-black)' : 'var(--lime)' }};">
                    WhatsApp (10 dígitos)
                </label>
                <input
                    type="tel"
                    id="telefono"
                    name="telefono"
                    value="{{ old('telefono', Auth::user()->telefono) }}"
                    maxlength="10"
                    minlength="10"
                    pattern="[0-9]{10}"
                    inputmode="numeric"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    placeholder="Ej. 9911234567"
                    required
                    style="width: 210px; margin-top: 0; background: var(--white); color: var(--ink-black);"
                >
            </div>
            <button type="submit" class="eb-cta-lime">
                {{ $tieneTelefono ? 'ACTUALIZAR NÚMERO' : 'GUARDAR NÚMERO ✓' }}
            </button>
        </form>

        @error('telefono')
            <div style="width: 100%; color: var(--coral); font-weight: 700; font-size: 0.85rem;">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- TARJETAS DE COBRO UNIFICADO --}}
    <div class="eb-summary-grid">
        <div class="eb-kpi-box">
            <span class="eb-kpi-label">Citas Activas ({{ $citasActivas->count() }})</span>
            <div class="eb-kpi-value">${{ number_format($totalCitas, 2) }}</div>
            <small style="color: var(--ink-muted);">Servicios por realizar</small>
        </div>

        <div class="eb-kpi-box">
            <span class="eb-kpi-label">Productos Apartados ({{ $pedidosPendientes->count() }})</span>
            <div class="eb-kpi-value">${{ number_format($totalPedidos, 2) }}</div>
            <small style="color: var(--ink-muted);">Por recoger en sucursal</small>
        </div>

        <div class="eb-kpi-box dark">
            <span class="eb-kpi-label">Total Unificado a Pagar en Sucursal</span>
            <div class="eb-kpi-value">${{ number_format($totalUnificado, 2) }} MXN</div>
            <small style="color: #d6d4cc;">Se liquida junto al llegar a tu cita o retiro</small>
        </div>
    </div>

    {{-- DETALLE DE LO PENDIENTE --}}
    <div class="eb-account-cols">
        <div class="eb-panel-box">
            <h2>Mis Citas Activas</h2>

            @forelse ($citasActivas as $cita)
                <div class="eb-item-row">
                    <div class="eb-item-top">
                        <strong>{{ $cita->servicio->nombre ?? 'Servicio' }}</strong>
                        <span class="eb-badge-gold">{{ strtoupper($cita->estado) }}</span>
                    </div>
                    <p style="font-size: 0.88rem; color: var(--ink-muted); margin-bottom: 0.35rem;">
                        Barbero: <strong>{{ $cita->barbero->nombre ?? 'Por asignar' }}</strong> ·
                        Fecha: <strong>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</strong> a las
                        <strong>{{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }}</strong>
                    </p>
                    <div style="font-weight: 700; font-size: 0.95rem;">
                        Subtotal servicio: ${{ number_format($cita->servicio->precio ?? 0, 2) }} MXN
                    </div>
                </div>
            @empty
                <p style="color: var(--ink-muted); margin-bottom: 1rem;">No tienes citas pendientes en este momento.</p>
                <a href="{{ route('citas') }}" class="eb-cta-lime">RESERVAR UNA SILLA ↗</a>
            @endforelse
        </div>

        <div class="eb-panel-box">
            <h2>Mis Productos Apartados</h2>

            @forelse ($pedidosPendientes as $pedido)
                <div class="eb-item-row">
                    <div class="eb-item-top">
                        <strong>Pedido #{{ str_pad($pedido->id, 4, '0', STR_PAD_LEFT) }}</strong>
                        <span class="eb-badge-gold">{{ strtoupper($pedido->estado) }}</span>
                    </div>
                    <p style="font-size: 0.88rem; color: var(--ink-muted); margin-bottom: 0.35rem;">
                        {{ $pedido->detalle_productos }}
                    </p>
                    <div style="font-weight: 700; font-size: 0.95rem;">
                        Subtotal productos: ${{ number_format($pedido->total, 2) }} MXN
                    </div>
                </div>
            @empty
                <p style="color: var(--ink-muted); margin-bottom: 1rem;">No tienes productos apartados pendientes de recoger.</p>
                <a href="{{ route('servicios') }}#productos" class="eb-bag-btn">EXPLORAR CATÁLOGO</a>
            @endforelse
        </div>
    </div>

    {{-- HISTORIAL DE VISITAS Y COMPRAS ANTERIORES --}}
    @if ($historialCitas->count() > 0 || $historialPedidos->count() > 0)
        <div class="eb-panel-box">
            <h2>Historial Reciente</h2>
            <table>
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Detalle</th>
                        <th>Importe</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($historialCitas as $hc)
                        <tr>
                            <td><strong>Cita</strong></td>
                            <td>{{ \Carbon\Carbon::parse($hc->fecha)->format('d/m/Y') }}</td>
                            <td>{{ $hc->servicio->nombre ?? 'Servicio' }} ({{ $hc->barbero->nombre ?? '' }})</td>
                            <td>${{ number_format($hc->servicio->precio ?? 0, 2) }} MXN</td>
                            <td><span class="duracion">{{ strtoupper($hc->estado) }}</span></td>
                        </tr>
                    @endforeach
                    @foreach ($historialPedidos as $hp)
                        <tr>
                            <td><strong>Productos</strong></td>
                            <td>{{ $hp->created_at->format('d/m/Y') }}</td>
                            <td>{{ $hp->detalle_productos }}</td>
                            <td>${{ number_format($hp->total, 2) }} MXN</td>
                            <td><span class="duracion">{{ strtoupper($hp->estado) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
