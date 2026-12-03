<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', "Eliel's Barber")</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    @livewireStyles
</head>
<body>

    <header>
        <h1>Eliel's Barber</h1>
        <p>@yield('subtitulo', 'Estilo, precisión y atención personalizada')</p>

        <nav aria-label="Navegación principal">
            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                <li><a href="{{ route('servicios') }}">Servicios y Productos</a></li>
                <li><a href="{{ route('barberos') }}">Nuestros Barberos</a></li>
                <li><a href="{{ route('citas') }}">Agendar Cita</a></li>
            </ul>
        </nav>
    </header>

    <main>
        @if (session('mensaje'))
            <aside role="alert">
                <p><strong>{{ session('mensaje') }}</strong></p>
            </aside>
        @endif

        @yield('contenido')
    </main>

    <footer>
        <p>Síguenos en redes oficiales:</p>
        <ul>
            <li><a href="#">Facebook - Eliel's Barber</a></li>
            <li><a href="#">Instagram - @elielsbarber</a></li>
        </ul>
        <small>&copy; 2026 Eliel's Barber. Todos los derechos reservados.</small>
    </footer>

    @livewireScripts
</body>
</html>
