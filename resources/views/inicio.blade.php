@extends('layouts.app')

@section('titulo', "Eliel's Barber Shop — Estilo, precisión y actitud")

@section('contenido')
<style>
    .eb-hero {
        display: grid;
        grid-template-columns: 1.05fr 0.95fr;
        min-height: 84vh;
        background-color: var(--ink-black);
        color: var(--white);
        border-bottom: var(--border-hard);
        position: relative;
        overflow: hidden;
    }

    .eb-hero-left {
        padding: 4rem 3.5rem 3rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 2.5rem;
    }

    .eb-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--lime);
    }

    .eb-hero-eyebrow::before {
        content: "";
        display: inline-block;
        width: 28px;
        height: 2px;
        background-color: var(--lime);
    }

    .eb-hero-title {
        font-size: clamp(2.8rem, 6vw, 5.4rem);
        line-height: 0.94;
        margin: 1.25rem 0 1.5rem;
        letter-spacing: -0.04em;
    }

    .eb-hero-title .accent-lime {
        color: var(--lime);
        display: block;
    }

    .eb-hero-desc {
        color: #c7c6c0;
        font-size: 1.05rem;
        max-width: 470px;
        line-height: 1.6;
        margin-bottom: 2rem;
    }

    .eb-hero-buttons {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 1.25rem;
    }

    .eb-btn-ghost {
        color: var(--white);
        text-decoration: none;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        padding: 0.65rem 0.5rem;
        border-bottom: 1.5px solid transparent;
        transition: color 0.2s, border-color 0.2s;
    }

    .eb-btn-ghost:hover {
        color: var(--lime);
        border-bottom-color: var(--lime);
    }

    .eb-hero-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        padding-top: 1.75rem;
        border-top: 1px solid #2b2b2b;
    }

    .eb-hero-meta strong {
        display: block;
        font-family: 'Archivo Black', sans-serif;
        font-size: 1.15rem;
        color: var(--white);
        margin-bottom: 0.2rem;
    }

    .eb-hero-meta span {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #8f8e88;
        display: block;
    }

    .eb-hero-right {
        position: relative;
        display: flex;
        background: #070707;
        min-height: 460px;
    }

    .eb-hero-photo {
        flex: 1;
        background-color: #070707;
        background-image:
            linear-gradient(to top, rgba(7, 7, 7, 0.85) 0%, rgba(7, 7, 7, 0.05) 35%, rgba(7, 7, 7, 0.15) 100%),
            url("{{ asset('images/logo-eliels.png') }}");
        background-size: contain;
        background-repeat: no-repeat;
        background-position: center;
        position: relative;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 1.5rem;
    }

    .eb-hero-badge-round {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        background-color: var(--lime);
        color: var(--ink-black);
        font-family: 'Archivo Black', sans-serif;
        font-size: 0.68rem;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0.65rem;
        line-height: 1.15;
        transform: rotate(-10deg);
        border: 2px solid var(--ink-black);
    }

    .eb-hero-caption {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: #d6d5cf;
        background: rgba(17, 17, 17, 0.75);
        padding: 0.35rem 0.65rem;
    }

    .eb-hero-vertical-bar {
        width: 46px;
        background-color: var(--lime);
        color: var(--ink-black);
        border-left: var(--border-hard);
        display: flex;
        align-items: center;
        justify-content: center;
        writing-mode: vertical-rl;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        user-select: none;
    }

    .eb-ribbon-wrap {
        background-color: var(--bg-stone);
        padding: 1.25rem 0 2rem;
        overflow: hidden;
    }

    .eb-ribbon {
        background-color: var(--lime);
        color: var(--ink-black);
        border-top: var(--border-hard);
        border-bottom: var(--border-hard);
        padding: 0.85rem 1rem;
        transform: rotate(-1.2deg) scale(1.02);
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 1.25rem;
        font-family: 'Archivo Black', sans-serif;
        font-size: 0.88rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .eb-ribbon span.plus {
        color: var(--coral);
        margin-right: 0.5rem;
    }

    .eb-section-block {
        max-width: 1320px;
        margin: 0 auto;
        padding: 3.5rem 1.5rem;
    }

    .eb-section-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .eb-section-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.16em;
        margin-bottom: 0.65rem;
    }

    .eb-section-kicker::before {
        content: "";
        width: 22px;
        height: 2px;
        background: var(--ink-black);
    }

    .eb-section-title {
        font-size: clamp(2.1rem, 4.5vw, 3.6rem);
        line-height: 0.96;
    }

    .eb-section-title span {
        display: block;
        font-weight: 400;
        font-style: italic;
    }

    .eb-section-note {
        max-width: 340px;
        font-size: 0.92rem;
        color: var(--ink-muted);
    }

    .eb-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        border: var(--border-hard);
        background: var(--bg-stone);
    }

    .eb-info-card {
        padding: 2rem 1.75rem;
        border-right: var(--border-hard);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1.25rem;
        transition: background-color 0.2s, color 0.2s;
    }

    .eb-info-card:last-child {
        border-right: none;
    }

    .eb-info-card.featured {
        background-color: var(--ink-black);
        color: var(--white);
    }

    .eb-info-num {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        opacity: 0.75;
    }

    .eb-info-card h3 {
        font-size: 1.35rem;
        margin-bottom: 0.5rem;
    }

    .eb-info-card p {
        font-size: 0.95rem;
        opacity: 0.85;
    }

    .eb-gallery-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .eb-work-card {
        border: var(--border-hard);
        background: var(--white);
        display: flex;
        flex-direction: column;
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .eb-work-card:hover {
        transform: translate(-3px, -3px);
        box-shadow: 6px 6px 0 var(--ink-black);
    }

    .eb-work-top {
        padding: 0.75rem 1rem;
        background: var(--bg-stone);
        border-bottom: var(--border-hard);
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.1em;
    }

    .eb-work-img {
        width: 100%;
        height: 290px;
        object-fit: cover;
        display: block;
        border-bottom: var(--border-hard);
    }

    .eb-work-body {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
    }

    .eb-work-body h3 {
        font-size: 1.2rem;
        margin-bottom: 0.35rem;
    }

    .eb-work-body p {
        font-size: 0.9rem;
        color: var(--ink-muted);
    }

    .eb-split-banner {
        display: grid;
        grid-template-columns: 1fr 1fr;
        border-top: var(--border-hard);
    }

    .eb-split-left {
        background-color: var(--lime);
        color: var(--ink-black);
        padding: 4.5rem 3.5rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 2rem;
    }

    .eb-split-left h2 {
        font-size: clamp(2.4rem, 4.5vw, 3.8rem);
        line-height: 0.95;
    }

    .eb-split-left p {
        max-width: 390px;
        font-size: 1rem;
        font-weight: 500;
    }

    .eb-split-address {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .eb-split-right {
        background-color: #161512;
        background-image: repeating-linear-gradient(
            -45deg,
            rgba(212, 175, 55, 0.08) 0px,
            rgba(212, 175, 55, 0.08) 2px,
            transparent 2px,
            transparent 14px
        );
        color: var(--bg-stone);
        padding: 4.5rem 3.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 1.75rem;
    }

    .eb-split-right h2 {
        font-size: clamp(2.2rem, 4vw, 3.4rem);
        line-height: 0.96;
    }

    .eb-btn-cream {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: var(--bg-stone);
        color: var(--ink-black);
        border: var(--border-hard);
        padding: 0.85rem 1.65rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        text-decoration: none;
        transition: background-color 0.2s, transform 0.15s;
    }

    .eb-btn-cream:hover {
        background-color: var(--lime);
        transform: translate(-2px, -2px);
    }

    @media (max-width: 980px) {
        .eb-hero { grid-template-columns: 1fr; }
        .eb-hero-left { padding: 3rem 1.5rem; }
        .eb-hero-right { min-height: 360px; }
        .eb-info-grid { grid-template-columns: 1fr; }
        .eb-info-card { border-right: none; border-bottom: var(--border-hard); }
        .eb-info-card:last-child { border-bottom: none; }
        .eb-gallery-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .eb-split-banner { grid-template-columns: 1fr; }
        .eb-split-left, .eb-split-right { padding: 3rem 1.5rem; }
    }

    @media (max-width: 640px) {
        .eb-gallery-grid { grid-template-columns: 1fr; }
        .eb-hero-meta { grid-template-columns: 1fr; gap: 1rem; }
        .eb-hero-vertical-bar { width: 34px; font-size: 0.62rem; }
    }
</style>

<div class="eb-hero">
    <div class="eb-hero-left">
        <div>
            <span class="eb-hero-eyebrow">EST. 2026 · ELIEL'S BARBER SHOP</span>

            <h1 class="eb-hero-title">
                TU PONES LA MEDIDA.
                <span class="accent-lime">NO DEJES TU CORTE DE ÚLTIMO.</span>
            </h1>

            <p class="eb-hero-desc">
                Somos una barbería enfocada en la imagen conforme a las tendencias actualizadas para el caballero.
            </p>

            <div class="eb-hero-buttons">
                <a href="{{ route('citas') }}" class="eb-cta-lime">AGENDAR CITA ↗</a>
                <a href="{{ route('servicios') }}" class="eb-btn-ghost">VER SERVICIOS ↓</a>
            </div>
        </div>

        <div class="eb-hero-meta">
            <div>
                <strong>ENTRE SEMANA</strong>
                <span>{{ $horarioSemana }}</span>
            </div>
            <div>
                <strong>DOMINGOS</strong>
                <span>{{ $horarioDomingo }}</span>
            </div>
        </div>
    </div>

    <div class="eb-hero-right">
        <div class="eb-hero-photo">
            <div class="eb-hero-badge-round">
                CORTE SIEMPRE A TIEMPO
            </div>
            <span class="eb-hero-caption">NO. 01 / EL ESTUDIO</span>
        </div>
        <div class="eb-hero-vertical-bar">
            PRECISIÓN · ACTITUD · OFICIO
        </div>
    </div>
</div>

<div class="eb-ribbon-wrap">
    <div class="eb-ribbon">
        <div><span class="plus">+</span>BARBA CON RITUAL</div>
        <div><span class="plus">+</span>BUENAS PLÁTICAS</div>
        <div><span class="plus">+</span>CORTE CON ACTITUD</div>
        <div><span class="plus">+</span>SIN POSES</div>
    </div>
</div>

<div class="eb-section-block">
    <div class="eb-section-head">
        <div>
            <span class="eb-section-kicker">EL ESTUDIO</span>
            <h2 class="eb-section-title">HORARIOS Y <span>UBICACIÓN.</span></h2>
        </div>
        <p class="eb-section-note">
            Consulta nuestra disponibilidad actualizada desde sucursal y ubica nuestro local en un clic.
        </p>
    </div>

    <div class="eb-info-grid">
        <div class="eb-info-card">
            <span class="eb-info-num">01 / SEMANA</span>
            <div>
                <h3>Lunes a Sábado</h3>
                <p>{{ $horarioSemana }}</p>
            </div>
            <span class="duracion">Atención con cita</span>
        </div>

        <div class="eb-info-card featured">
            <span class="eb-info-num" style="color: var(--lime);">02 / SUCURSAL</span>
            <div>
                <h3>Dirección</h3>
                <p style="color: #d6d5cf;">{{ $direccion }}</p>
            </div>
            @if ($mapaUrl)
                <a href="{{ $mapaUrl }}" target="_blank" rel="noopener" class="eb-cta-lime" style="align-self: flex-start;">VER EN MAPA ↗</a>
            @else
                <a href="{{ route('citas') }}" class="eb-cta-lime" style="align-self: flex-start;">RESERVAR SILLA ↗</a>
            @endif
        </div>

        <div class="eb-info-card">
            <span class="eb-info-num">03 / FIN DE SEMANA</span>
            <div>
                <h3>Domingos</h3>
                <p>{{ $horarioDomingo }}</p>
            </div>
            <span class="duracion">Horario especial</span>
        </div>
    </div>
</div>

<div class="eb-section-block" style="padding-top: 1rem;">
    <div class="eb-section-head">
        <div>
            <span class="eb-section-kicker">EVIDENCIA DE NUESTRO TRABAJO</span>
            <h2 class="eb-section-title">GALERÍA DE <span>CORTES.</span></h2>
        </div>
        <p class="eb-section-note">
            Resultados reales hechos en nuestra silla. Si te gusta algún estilo, resérvalo directo.
        </p>
    </div>

    @if ($evidencias->count() > 0)
        <div class="eb-gallery-grid">
            @foreach ($evidencias as $index => $evidencia)
                <div class="eb-work-card">
                    <div class="eb-work-top">
                        <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} / EVIDENCIA</span>
                        <span>ELIELS'</span>
                    </div>

                    <img src="{{ asset('storage/' . $evidencia->imagen) }}" alt="{{ $evidencia->titulo }}" class="eb-work-img">

                    <div class="eb-work-body">
                        <div>
                            <h3>{{ $evidencia->titulo }}</h3>
                            @if ($evidencia->descripcion)
                                <p>{{ $evidencia->descripcion }}</p>
                            @endif
                        </div>
                        <a href="{{ route('citas') }}" class="eb-cta-lime" style="align-self: flex-start;">PEDIR ESTE ESTILO ↗</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="eb-info-card" style="border: var(--border-hard);">
            <p>Aún no hay evidencias publicadas en la galería. El administrador puede subir fotos desde su panel.</p>
        </div>
    @endif
</div>

<div class="eb-split-banner">
    <div class="eb-split-left">
        <h2>NO ES SOLO<br>UN CORTE.</h2>
        <p>Es tu pausa. Buena música, atención personalizada y cero prisas. Aquí vienes a salir mejor de como entraste.</p>
        <div class="eb-split-address">{{ $direccion }}</div>
    </div>

    <div class="eb-split-right">
        <h2>UFFF..!!! QUE NO TE TRASQUILEN<br>VE A LO SEGURO..NENÉ</h2>
        <a href="{{ route('citas') }}" class="eb-btn-cream">RESERVA TU SILLA ↗</a>
    </div>
</div>
@endsection
