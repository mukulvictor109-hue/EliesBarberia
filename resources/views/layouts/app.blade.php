<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', "Eliel's Barber Shop")</title>

    <!-- Tipografías estilo Figma: Archivo Black (Títulos) + Space Grotesk (Textos) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    @livewireStyles

    <style>
        :root {
            --bg-stone: #EAE8E1;
            --bg-stone-dark: #DFDDD5;
            --ink-black: #111111;
            --ink-muted: #55544F;
            --lime: #D4AF37;
            --lime-hover: #E5C158;
            --coral: #F24822;
            --white: #FFFFFF;
            --border-hard: 1.5px solid #111111;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-stone);
            color: var(--ink-black);
            font-family: 'Space Grotesk', sans-serif;
            line-height: 1.5;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        h1, h2, h3, .font-display {
            font-family: 'Archivo Black', sans-serif;
            text-transform: uppercase;
            letter-spacing: -0.03em;
            line-height: 0.98;
        }

        /* ================= NAVBAR ESTILO FIGMA ================= */
        .eb-navbar {
            background-color: var(--bg-stone);
            border-bottom: var(--border-hard);
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .eb-nav-container {
            max-width: 1380px;
            margin: 0 auto;
            padding: 0.9rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .eb-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: var(--ink-black);
        }

        .eb-brand-badge {
            background-color: var(--ink-black);
            color: var(--lime);
            font-family: 'Archivo Black', sans-serif;
            font-size: 0.95rem;
            padding: 0.55rem 0.65rem;
            letter-spacing: -0.04em;
        }

        .eb-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .eb-brand-text strong {
            font-family: 'Archivo Black', sans-serif;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
        }

        .eb-brand-text span {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .eb-nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            list-style: none;
        }

        .eb-nav-links a {
            text-decoration: none;
            color: var(--ink-black);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.35rem 0;
            border-bottom: 2px solid transparent;
            transition: border-color 0.2s;
        }

        .eb-nav-links a:hover,
        .eb-nav-links a.active {
            border-bottom-color: var(--ink-black);
        }

        .eb-nav-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .eb-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: var(--white);
            border: var(--border-hard);
            padding: 0.35rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--ink-black);
        }

        .eb-user-pill img {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            object-fit: cover;
        }

        .eb-bag-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            text-decoration: none;
            color: var(--ink-black);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.5rem 0.75rem;
            border: var(--border-hard);
            background: var(--bg-stone);
            transition: background 0.2s;
        }

        .eb-bag-btn:hover {
            background: var(--white);
        }

        .eb-bag-count {
            background: var(--ink-black);
            color: var(--white);
            font-size: 0.7rem;
            padding: 0.15rem 0.4rem;
            font-weight: 700;
        }

        .eb-cta-lime {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: var(--lime);
            color: var(--ink-black);
            border: var(--border-hard);
            padding: 0.65rem 1.15rem;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.15s, background-color 0.2s;
        }

        .eb-cta-lime:hover {
            background-color: var(--lime-hover);
            transform: translate(-2px, -2px);
            box-shadow: 3px 3px 0 var(--ink-black);
        }

        .eb-logout-btn {
            background: var(--ink-black);
            color: var(--white);
            border: var(--border-hard);
            padding: 0.5rem 0.75rem;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            cursor: pointer;
        }

        .eb-menu-toggle {
            display: none;
            background: var(--ink-black);
            color: var(--lime);
            border: var(--border-hard);
            padding: 0.5rem 0.8rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            cursor: pointer;
        }

        /* ================= CONTENEDOR PRINCIPAL Y ESTILOS BASE ================= */
        main.eb-main {
            flex: 1;
            width: 100%;
        }

        .eb-container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        /* Alertas / Notificaciones */
        aside[role="alert"], .eb-alert {
            background-color: var(--lime);
            color: var(--ink-black);
            border: var(--border-hard);
            box-shadow: 4px 4px 0 var(--ink-black);
            padding: 1rem 1.25rem;
            margin: 1.25rem auto;
            max-width: 1320px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        /* Secciones, tarjetas, tablas y formularios heredados */
        .eb-main section {
            max-width: 1320px;
            margin: 0 auto;
            padding: 2.5rem 1.5rem;
        }

        .eb-main section > h2 {
            font-size: clamp(1.8rem, 4vw, 3rem);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: var(--border-hard);
        }

        .eb-main article {
            background: var(--bg-stone);
            border: var(--border-hard);
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            transition: transform 0.15s, box-shadow 0.15s;
        }

        .eb-main article:hover {
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 var(--ink-black);
        }

        .eb-main article h3 {
            font-size: 1.35rem;
            margin-bottom: 0.5rem;
        }

        .eb-main article p {
            margin-bottom: 0.75rem;
            color: var(--ink-muted);
        }

        .eb-main article a,
        .eb-main button[type="submit"],
        .eb-main button[type="button"] {
            display: inline-block;
            background-color: var(--ink-black);
            color: var(--white);
            border: var(--border-hard);
            padding: 0.65rem 1.15rem;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s, color 0.2s;
        }

        .eb-main article a:hover,
        .eb-main button[type="submit"]:hover,
        .eb-main button[type="button"]:hover {
            background-color: var(--lime);
            color: var(--ink-black);
        }

        /* Formularios y Fieldsets */
        fieldset {
            border: var(--border-hard);
            background: var(--white);
            padding: 1.5rem;
            margin: 1rem 0;
        }

        legend {
            background: var(--ink-black);
            color: var(--lime);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.35rem 0.85rem;
        }

        label {
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        input[type="date"],
        input[type="time"],
        input[type="number"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            max-width: 520px;
            padding: 0.7rem 0.85rem;
            margin-top: 0.35rem;
            border: var(--border-hard);
            background: var(--bg-stone);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.95rem;
            color: var(--ink-black);
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            background: var(--white);
            box-shadow: 3px 3px 0 var(--lime);
        }

        /* Tablas responsivas */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border: var(--border-hard);
            margin: 1rem 0;
            display: block;
            overflow-x: auto;
        }

        thead {
            background: var(--ink-black);
            color: var(--white);
        }

        th, td {
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 1px solid #ccc;
            font-size: 0.88rem;
        }

        th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--lime);
        }

        .duracion {
            display: inline-block;
            background: var(--lime);
            color: var(--ink-black);
            padding: 0.15rem 0.5rem;
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        /* ================= VENTANA EMERGENTE DE AYUDA CONTEXTUAL Y MODALES ================= */
        .eb-help-fab {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 990;
            background-color: var(--ink-black);
            color: var(--lime);
            border: 2px solid var(--lime);
            box-shadow: 4px 4px 0 var(--ink-black);
            padding: 0.75rem 1.1rem;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.15s;
        }

        .eb-help-fab:hover {
            transform: translate(-2px, -2px);
            background-color: var(--lime);
            color: var(--ink-black);
            border-color: var(--ink-black);
        }

        .eb-help-inline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            background: var(--lime);
            color: var(--ink-black);
            border: 1.5px solid var(--ink-black);
            font-weight: 700;
            font-size: 0.75rem;
            cursor: pointer;
            margin-left: 0.4rem;
            vertical-align: middle;
        }

        .eb-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 17, 17, 0.78);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .eb-modal-backdrop.open {
            display: flex;
        }

        .eb-modal-card {
            background: var(--bg-stone);
            border: 2px solid var(--ink-black);
            box-shadow: 8px 8px 0 var(--lime);
            max-width: 540px;
            width: 100%;
            overflow: hidden;
            animation: modalPop 0.18s ease-out;
        }

        @keyframes modalPop {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .eb-modal-header {
            background: var(--ink-black);
            color: var(--white);
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .eb-modal-header span {
            color: var(--lime);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            display: block;
        }

        .eb-modal-header h3 {
            font-size: 1.15rem;
            margin-top: 0.2rem;
        }

        .eb-modal-close {
            background: var(--coral);
            color: var(--white);
            border: none;
            width: 32px;
            height: 32px;
            font-weight: 700;
            cursor: pointer;
        }

        .eb-modal-body {
            padding: 1.35rem;
            font-size: 0.95rem;
        }

        .eb-modal-body ul {
            margin: 0.85rem 0 0 1.2rem;
        }

        .eb-modal-body li {
            margin-bottom: 0.55rem;
        }

        .eb-modal-footer {
            padding: 0.85rem 1.35rem;
            background: var(--bg-stone-dark);
            border-top: var(--border-hard);
            text-align: right;
            display: flex;
            justify-content: flex-end;
            gap: 0.65rem;
        }

        /* ================= BANNER DE COOKIES ================= */
        .eb-cookie-banner {
            display: none;
            position: fixed;
            bottom: 1.25rem;
            left: 1.25rem;
            right: 1.25rem;
            max-width: 720px;
            z-index: 995;
            background: var(--ink-black);
            color: var(--white);
            border: 2px solid var(--lime);
            box-shadow: 6px 6px 0 var(--ink-black);
            padding: 1.15rem 1.35rem;
            gap: 1rem;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .eb-cookie-banner.show {
            display: flex;
        }

        /* ================= FOOTER ESTILO FIGMA ================= */
        .eb-footer {
            background-color: var(--ink-black);
            color: var(--white);
            border-top: var(--border-hard);
            margin-top: auto;
        }

        .eb-footer-grid {
            max-width: 1320px;
            margin: 0 auto;
            padding: 3.5rem 1.5rem 2rem;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 2rem;
        }

        .eb-footer-tagline {
            color: #9e9d97;
            font-size: 0.9rem;
            max-width: 240px;
        }

        .eb-footer h4 {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--lime);
            margin-bottom: 0.9rem;
        }

        .eb-footer ul {
            list-style: none;
        }

        .eb-footer li {
            margin-bottom: 0.55rem;
        }

        .eb-footer a {
            color: var(--white);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .eb-footer a:hover {
            color: var(--lime);
        }

        .eb-footer-bottom {
            max-width: 1320px;
            margin: 0 auto;
            padding: 1.25rem 1.5rem;
            border-top: 1px solid #292929;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            font-size: 0.72rem;
            color: #7c7b76;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ================= RESPONSIVE (TABLET Y CELULAR) ================= */
        @media (max-width: 1024px) {
            .eb-nav-links {
                gap: 1rem;
            }
            .eb-footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 820px) {
            .eb-menu-toggle {
                display: inline-block;
            }

            .eb-nav-container {
                flex-wrap: wrap;
            }

            .eb-nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                padding: 1rem 0;
                border-top: 1px solid #ccc;
                gap: 0.75rem;
            }

            .eb-nav-links.open {
                display: flex;
            }

            .eb-nav-actions {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
                padding-top: 0.5rem;
            }

            .eb-footer-grid {
                grid-template-columns: 1fr;
            }

            .eb-help-fab {
                bottom: 1rem;
                right: 1rem;
                padding: 0.65rem 0.9rem;
                font-size: 0.74rem;
            }
        }
    </style>
</head>
<body>
    @php
        $carritoNav = session('carrito', []);
        $cantidadBolsa = 0;
        foreach ($carritoNav as $itemNav) {
            $cantidadBolsa += $itemNav['cantidad'];
        }
        $esAdminNav = Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->email === 'admin@elielsbarber.com');
        $urlFacebook = \App\Models\Configuracion::where('clave', 'red_facebook')->value('valor');
        $urlInstagram = \App\Models\Configuracion::where('clave', 'red_instagram')->value('valor');
        $urlTiktok = \App\Models\Configuracion::where('clave', 'red_tiktok')->value('valor');
    @endphp

    <header class="eb-navbar">
        <div class="eb-nav-container">
            <a href="{{ route('inicio') }}" class="eb-brand">
                <span class="eb-brand-badge">E/B</span>
                <span class="eb-brand-text">
                    <strong>ELIELS'</strong>
                    <span>BARBER SHOP</span>
                </span>
            </a>

            <button type="button" class="eb-menu-toggle" onclick="document.getElementById('ebNavLinks').classList.toggle('open')">
                ☰ Menú
            </button>

            <ul class="eb-nav-links" id="ebNavLinks">
                <li><a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'active' : '' }}">Inicio</a></li>
                <li><a href="{{ route('servicios') }}" class="{{ request()->routeIs('servicios') ? 'active' : '' }}">Servicios y Productos</a></li>
                <li><a href="{{ route('barberos') }}" class="{{ request()->routeIs('barberos') ? 'active' : '' }}">Barberos</a></li>

                @auth
                    @if ($esAdminNav)
                        <li><a href="{{ route('admin') }}" class="{{ request()->routeIs('admin') ? 'active' : '' }}">Panel Admin</a></li>
                    @else
                        <li><a href="{{ route('mi-cuenta') }}" class="{{ request()->routeIs('mi-cuenta') ? 'active' : '' }}">Mi Cuenta</a></li>
                    @endif
                @else
                    <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Iniciar Sesión</a></li>
                @endauth
            </ul>

            <div class="eb-nav-actions">
                @auth
                    <span class="eb-user-pill">
                        @if (Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt="Avatar">
                        @endif
                        {{ Auth::user()->name }}
                    </span>

                    <form id="ebLogoutForm" method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="button" class="eb-logout-btn" onclick="abrirConfirmacionSalida()">Salir</button>
                    </form>
                @endauth

                @if ($esAdminNav)
                    <a href="{{ route('admin') }}" class="eb-cta-lime">
                        PANEL ADMIN ↗
                    </a>
                @else
                    <a href="{{ route('servicios') }}#carrito" class="eb-bag-btn" title="Ver productos apartados">
                        BOLSA <span class="eb-bag-count">{{ str_pad($cantidadBolsa, 2, '0', STR_PAD_LEFT) }}</span>
                    </a>

                    <a href="{{ route('citas') }}" class="eb-cta-lime">
                        AGENDAR ↗
                    </a>
                @endif
            </div>
        </div>
    </header>

    @if (session('mensaje'))
        <div style="padding: 0 1.5rem;">
            <aside role="alert">
                <span>{{ session('mensaje') }}</span>
                <button type="button" onclick="this.parentElement.remove()" style="background: #111; color: #fff; border: none; padding: 0.25rem 0.6rem; cursor: pointer;">✕</button>
            </aside>
        </div>
    @endif

    <main class="eb-main">
        @yield('contenido')
    </main>

    <!-- Banner de Aviso de Cookies -->
    <div class="eb-cookie-banner" id="ebCookieBanner" role="region" aria-label="Aviso de cookies">
        <div style="flex: 1; min-width: 240px;">
            <strong style="color: var(--lime); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; display: block; margin-bottom: 0.2rem;">
                USO DE COOKIES Y SEGURIDAD DE SESIÓN
            </strong>
            <p style="font-size: 0.84rem; color: #EAE8E1; margin: 0;">
                Utilizamos cookies esenciales y cifradas para mantener tu sesión activa, proteger tus formularios contra ataques CSRF y recordar los productos apartados en tu bolsa.
            </p>
        </div>
        <button type="button" class="eb-cta-lime" onclick="aceptarCookies()">
            ACEPTAR COOKIES ✓
        </button>
    </div>

    <!-- Modal de Confirmación al Cerrar Sesión -->
    @auth
    <div class="eb-modal-backdrop" id="ebLogoutModal" onclick="if(event.target === this) cerrarConfirmacionSalida()">
        <div class="eb-modal-card" role="dialog" aria-modal="true" aria-labelledby="ebLogoutTitle">
            <div class="eb-modal-header">
                <div>
                    <span>Confirmación de Seguridad</span>
                    <h3 id="ebLogoutTitle">Cerrar Sesión</h3>
                </div>
                <button type="button" class="eb-modal-close" onclick="cerrarConfirmacionSalida()">✕</button>
            </div>
            <div class="eb-modal-body">
                <p style="font-size: 1rem; margin-bottom: 0.5rem;">
                    ¿Estás seguro que quieres salir de la sesión como <strong>{{ Auth::user()->name }}</strong>?
                </p>
                <p style="font-size: 0.85rem; color: var(--ink-muted); margin: 0;">
                    Tendrás que volver a iniciar sesión para agendar citas o consultar tu cuenta.
                </p>
            </div>
            <div class="eb-modal-footer">
                <button type="button" class="eb-bag-btn" onclick="cerrarConfirmacionSalida()">Cancelar</button>
                <button type="button" class="eb-logout-btn" style="padding: 0.65rem 1.15rem; background: var(--coral);" onclick="document.getElementById('ebLogoutForm').submit()">
                    Sí, cerrar sesión
                </button>
            </div>
        </div>
    </div>
    @endauth

    <!-- Botón flotante de Ayuda Contextual -->
    <button type="button" class="eb-help-fab" onclick="abrirAyudaContextual()">
        <span>?</span> Guía de esta pantalla
    </button>

    <!-- Ventana Emergente (Modal) de Ayuda -->
    <div class="eb-modal-backdrop" id="ebHelpModal" onclick="if(event.target === this) cerrarAyuda()">
        <div class="eb-modal-card" role="dialog" aria-modal="true" aria-labelledby="ebModalTitle">
            <div class="eb-modal-header">
                <div>
                    <span>Asistente de Acción · Eliel's Barber</span>
                    <h3 id="ebModalTitle">Ayuda de Navegación</h3>
                </div>
                <button type="button" class="eb-modal-close" onclick="cerrarAyuda()">✕</button>
            </div>
            <div class="eb-modal-body" id="ebModalBody"></div>
            <div class="eb-modal-footer">
                <button type="button" class="eb-cta-lime" onclick="cerrarAyuda()">Entendido ✓</button>
            </div>
        </div>
    </div>

    <footer class="eb-footer">
        <div class="eb-footer-grid">
            <div>
                <a href="{{ route('inicio') }}" class="eb-brand" style="color: #fff; margin-bottom: 1rem;">
                    <span class="eb-brand-badge">E/B</span>
                    <span class="eb-brand-text">
                        <strong>ELIELS'</strong>
                        <span style="color: #9e9d97;">BARBER SHOP</span>
                    </span>
                </a>
                <p class="eb-footer-tagline">Hecho con oficio.<br>Llevado con actitud.</p>
            </div>

            <div>
                <h4>Navegación</h4>
                <ul>
                    <li><a href="{{ route('servicios') }}">Servicios</a></li>
                    <li><a href="{{ route('barberos') }}">Barberos</a></li>
                    <li><a href="{{ route('servicios') }}#productos">Productos</a></li>
                    @if (!$esAdminNav)
                        <li><a href="{{ route('citas') }}">Agendar Cita</a></li>
                    @endif
                    <li><a href="{{ route('terminos') }}">Términos y Condiciones</a></li>
                </ul>
            </div>

            <div>
                <h4>Acceso</h4>
                <ul>
                    @if ($esAdminNav)
                        <li><a href="{{ route('admin') }}">Panel de Administración</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Iniciar Sesión</a></li>
                        <li><a href="{{ route('google.login') }}">Continuar con Google</a></li>
                        <li><a href="{{ route('servicios') }}#carrito">Mi Bolsa de Apartados</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h4>Redes Oficiales</h4>
                <ul>
                    @if ($urlFacebook)
                        <li><a href="{{ $urlFacebook }}" target="_blank" rel="noopener">Facebook ↗</a></li>
                    @endif
                    @if ($urlInstagram)
                        <li><a href="{{ $urlInstagram }}" target="_blank" rel="noopener">Instagram ↗</a></li>
                    @endif
                    @if ($urlTiktok)
                        <li><a href="{{ $urlTiktok }}" target="_blank" rel="noopener">TikTok ↗</a></li>
                    @endif
                    @if (!$urlFacebook && !$urlInstagram && !$urlTiktok)
                        <li style="color: #9e9d97; font-size: 0.78rem;">Próximamente en redes</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="eb-footer-bottom">
            <span>© {{ date('Y') }} ELIELS' BARBER SHOP · TODOS LOS DERECHOS RESERVADOS</span>
            <span><a href="{{ route('terminos') }}" style="color: #9e9d97; text-decoration: none;">TÉRMINOS Y CONDICIONES</a> · ESTILO · PRECISIÓN · OFICIO</span>
        </div>
    </footer>

    @livewireScripts

    <script>
        const ayudasPorRuta = {
            'inicio': {
                titulo: 'Bienvenido a Eliel\'s Barber',
                html: `<p>Desde esta pantalla principal puedes conocer el estudio y comenzar tu reserva:</p>
                       <ul>
                         <li><strong>Botón Agendar ↗:</strong> Te lleva directo al calendario para elegir barbero, servicio y horario.</li>
                         <li><strong>Horarios y Ubicación:</strong> Consulta los horarios vigentes de atención y la dirección del local.</li>
                         <li><strong>Galería de Cortes:</strong> Revisa fotos reales de trabajos realizados en la barbería.</li>
                       </ul>`
            },
            'servicios': {
                titulo: 'Catálogo y Bolsa de Apartados',
                html: `<p>Aquí puedes consultar precios o apartar productos para recoger en tienda:</p>
                       <ul>
                         <li><strong>Servicios:</strong> Haz clic en <em>Reservar este servicio</em> para ir a citas con el corte ya preseleccionado.</li>
                         <li><strong>Agregar al carrito:</strong> Suma pomadas, ceras o aceites a tu <strong>Bolsa</strong> en la parte inferior.</li>
                         <li><strong>Confirmar Pedido:</strong> No requiere pago en línea; solo confirma tus datos para apartarlo y pagarlo al recoger.</li>
                       </ul>`
            },
            'barberos': {
                titulo: 'Equipo de Barberos',
                html: `<p>Conoce la especialidad y experiencia de cada barbero antes de reservar:</p>
                       <ul>
                         <li>Revisa el perfil de cada barbero disponible en sucursal.</li>
                         <li>Usa el botón <strong>Agendar ↗</strong> para elegir directamente con quién deseas atenderte.</li>
                       </ul>`
            },
            'citas': {
                titulo: '¿Cómo agendar tu cita?',
                html: `<p>Completa los pasos del formulario en orden para asegurar tu silla sin esperas:</p>
                       <ul>
                         <li><strong>1. Servicio y Barbero:</strong> Elige el corte o ritual y tu barbero de preferencia.</li>
                         <li><strong>2. Fecha y Hora:</strong> Selecciona el día y un horario disponible.</li>
                         <li><strong>3. Tus Datos:</strong> Verifica tu nombre y teléfono de contacto (máximo 3 citas activas simultáneas).</li>
                       </ul>`
            },
            'mi-cuenta': {
                titulo: 'Tu Cuenta Unificada',
                html: `<p>Consulta en un solo lugar todo lo que tienes reservado en sucursal:</p>
                       <ul>
                         <li><strong>WhatsApp Guardado:</strong> Registra tu teléfono de 10 dígitos para no volver a escribirlo.</li>
                         <li><strong>Citas y Productos:</strong> Revisa la suma total unificada a liquidar al llegar a tu cita.</li>
                       </ul>`
            },
            'terminos': {
                titulo: 'Términos y Condiciones',
                html: `<p>Consulta las reglas de reservación de citas, límite de 3 servicios activos, apartado de productos en sucursal y políticas de uso de cookies.</p>`
            },
            'login': {
                titulo: 'Acceso de Clientes',
                html: `<p>Inicia sesión en un clic con tu cuenta de Google para agendar citas, apartar productos y ver tu cuenta unificada.</p>`
            },
            'admin': {
                titulo: 'Panel de Control de Sucursal',
                html: `<p>Desde aquí administras toda la operación diaria de Eliel's Barber:</p>
                       <ul>
                         <li><strong>Caja / Cobro Unificado:</strong> Cobra juntos en un solo clic el corte y los productos apartados de un cliente.</li>
                         <li><strong>Inventario y Catálogo:</strong> Controla existencias de productos, barberos, servicios y galería.</li>
                         <li><strong>Redes y Seguridad:</strong> Configura tus enlaces oficiales y actualiza tu correo y contraseña de administrador.</li>
                       </ul>`
            }
        };

        function abrirAyudaContextual(clavePersonalizada = null) {
            const rutaActual = clavePersonalizada || "{{ request()->route()?->getName() ?? 'inicio' }}";
            const info = ayudasPorRuta[rutaActual] || ayudasPorRuta['inicio'];
            document.getElementById('ebModalTitle').textContent = info.titulo;
            document.getElementById('ebModalBody').innerHTML = info.html;
            document.getElementById('ebHelpModal').classList.add('open');
        }

        function cerrarAyuda() {
            document.getElementById('ebHelpModal').classList.remove('open');
        }

        function abrirConfirmacionSalida() {
            const modal = document.getElementById('ebLogoutModal');
            if (modal) modal.classList.add('open');
        }

        function cerrarConfirmacionSalida() {
            const modal = document.getElementById('ebLogoutModal');
            if (modal) modal.classList.remove('open');
        }

        // Gestión del banner de cookies
        document.addEventListener('DOMContentLoaded', function () {
            if (!document.cookie.split('; ').find(row => row.startsWith('eb_cookies_aceptadas='))) {
                document.getElementById('ebCookieBanner').classList.add('show');
            }
        });

        function aceptarCookies() {
            const maxAge = 60 * 60 * 24 * 180; // 180 días
            document.cookie = "eb_cookies_aceptadas=1; path=/; max-age=" + maxAge + "; SameSite=Lax";
            document.getElementById('ebCookieBanner').classList.remove('show');
        }
    </script>
</body>
</html>
