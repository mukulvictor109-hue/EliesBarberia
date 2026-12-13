@extends('layouts.app')

@section('titulo', "Nuestros Barberos - Eliel's Barber")

@section('contenido')
@php
    $esAdmin = auth()->check() && (auth()->user()->email === 'admin@elielsbarber.com' || auth()->user()->role === 'admin');
    $fotosBarberosDefault = [
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80',
    ];
@endphp

<style>
    .eb-barbers-wrap {
        max-width: 1320px;
        margin: 0 auto;
        padding: 3rem 1.5rem 4.5rem;
    }

    .eb-head-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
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
        font-size: clamp(2.2rem, 5vw, 3.8rem);
        line-height: 0.95;
    }

    .eb-title-xl span {
        display: block;
        font-weight: 400;
        font-style: italic;
    }

    .eb-sub-note {
        max-width: 360px;
        font-size: 0.92rem;
        color: var(--ink-muted);
    }

    .eb-barbers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 1.75rem;
    }

    .eb-barber-card {
        border: var(--border-hard);
        background: var(--white);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .eb-barber-card:hover {
        transform: translate(-3px, -3px);
        box-shadow: 6px 6px 0 var(--ink-black);
    }

    .eb-barber-media {
        position: relative;
        height: 300px;
        border-bottom: var(--border-hard);
        overflow: hidden;
        background: #141414;
    }

    .eb-barber-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
        filter: grayscale(15%);
        transition: transform 0.35s ease, filter 0.35s ease;
    }

    .eb-barber-card:hover .eb-barber-media img {
        transform: scale(1.04);
        filter: grayscale(0%);
    }

    .eb-barber-badges {
        position: absolute;
        top: 0.85rem;
        left: 0.85rem;
        right: 0.85rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .eb-barber-num {
        background: var(--ink-black);
        color: var(--lime);
        border: 1px solid var(--lime);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.22rem 0.55rem;
        letter-spacing: 0.1em;
    }

    .eb-barber-role {
        background: var(--lime);
        color: var(--ink-black);
        border: 1px solid var(--ink-black);
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 0.24rem 0.6rem;
        letter-spacing: 0.08em;
    }

    .eb-barber-body {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1.25rem;
    }

    .eb-barber-body h2 {
        font-size: 1.55rem;
        margin-bottom: 0.45rem;
    }

    .eb-barber-spec {
        font-size: 0.92rem;
        color: var(--ink-muted);
    }

    .eb-barber-schedule {
        padding-top: 0.9rem;
        border-top: 1px dashed #bdbbb2;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--ink-black);
    }

    .eb-barber-cta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding: 0.95rem 1.35rem;
        background: var(--ink-black);
        color: var(--white);
        border: none;
        border-top: var(--border-hard);
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        text-decoration: none;
        transition: background-color 0.2s, color 0.2s;
    }

    .eb-barber-cta:hover {
        background: var(--lime);
        color: var(--ink-black);
    }
</style>

<div class="eb-barbers-wrap">
    <div class="eb-head-row">
        <div>
            <span class="eb-kicker">EL EQUIPO</span>
            <h1 class="eb-title-xl">MANOS DE <span>OFICIO.</span></h1>
        </div>
        <p class="eb-sub-note">
            Conoce a nuestros barberos activos, su especialidad y horarios de atención antes de reservar tu silla.
        </p>
    </div>

    @if ($barberos->count() > 0)
        <div class="eb-barbers-grid">
            @foreach ($barberos as $index => $barbero)
                @php
                    $imgBarbero = !empty($barbero->foto)
                        ? asset('storage/' . $barbero->foto)
                        : $fotosBarberosDefault[$index % count($fotosBarberosDefault)];
                @endphp

                <article class="eb-barber-card" style="padding: 0; margin: 0; background: var(--white);">
                    <div>
                        <div class="eb-barber-media">
                            <img src="{{ $imgBarbero }}" alt="{{ $barbero->nombre }}">
                            <div class="eb-barber-badges">
                                <span class="eb-barber-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="eb-barber-role">{{ $barbero->puesto }}</span>
                            </div>
                        </div>

                        <div class="eb-barber-body">
                            <div>
                                <h2>{{ $barbero->nombre }}</h2>
                                <p class="eb-barber-spec" style="margin-bottom: 0;">{{ $barbero->especialidad }}</p>
                            </div>

                            <div class="eb-barber-schedule">
                                Horario: {{ $barbero->horario }}
                            </div>
                        </div>
                    </div>

                    @if (!$esAdmin)
                        <a href="{{ route('citas', ['barbero' => $barbero->id]) }}" class="eb-barber-cta">
                            <span>AGENDAR CON {{ strtoupper($barbero->nombre) }}</span>
                            <span>↗</span>
                        </a>
                    @else
                        <div class="eb-barber-cta" style="background: #2b2b28; cursor: default;">
                            <span>PERFIL ACTIVO EN SUCURSAL</span>
                            <span>●</span>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @else
        <p>No hay barberos activos registrados por el momento.</p>
    @endif
</div>
@endsection
