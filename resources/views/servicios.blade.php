@extends('layouts.app')

@section('titulo', "Servicios y Productos - Eliel's Barber")

@section('contenido')
@php
    $carrito = session('carrito', []);
    $totalCarrito = 0;
    foreach ($carrito as $item) {
        $totalCarrito += $item['precio'] * $item['cantidad'];
    }
    $esAdmin = auth()->check() && (auth()->user()->email === 'admin@elielsbarber.com' || auth()->user()->role === 'admin');
@endphp

<style>
    .eb-page-wrap {
        max-width: 1320px;
        margin: 0 auto;
        padding: 3rem 1.5rem;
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

    /* ================= TARJETAS DE SERVICIOS CON IMAGEN ================= */
    .eb-rituals-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 1.5rem;
    }

    .eb-ritual-card {
        border: var(--border-hard);
        background: var(--white);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s, box-shadow 0.15s, background-color 0.2s, color 0.2s;
    }

    .eb-ritual-card:hover {
        transform: translate(-3px, -3px);
        box-shadow: 6px 6px 0 var(--ink-black);
        background-color: var(--ink-black);
        color: var(--white);
    }

    .eb-ritual-card:hover p {
        color: #c7c6c0;
    }

    .eb-ritual-media {
        position: relative;
        height: 210px;
        border-bottom: var(--border-hard);
        overflow: hidden;
        background: #1a1a1a;
    }

    .eb-ritual-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .eb-ritual-card:hover .eb-ritual-media img {
        transform: scale(1.05);
    }

    .eb-ritual-top-tag {
        position: absolute;
        top: 0.75rem;
        left: 0.75rem;
        right: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        pointer-events: none;
    }

    .eb-num-pill {
        background: var(--ink-black);
        color: var(--lime);
        border: 1px solid var(--lime);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.2rem 0.55rem;
        letter-spacing: 0.1em;
    }

    .eb-ritual-badge {
        background: var(--coral);
        color: var(--white);
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.25rem 0.55rem;
        letter-spacing: 0.12em;
    }

    .eb-ritual-body {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .eb-ritual-card h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    .eb-ritual-card p {
        font-size: 0.9rem;
        color: var(--ink-muted);
        margin-bottom: 1.5rem;
    }

    .eb-ritual-footer {
        padding-top: 1rem;
        border-top: 1px solid currentColor;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .eb-ritual-time {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .eb-ritual-price {
        font-family: 'Archivo Black', sans-serif;
        font-size: 1.25rem;
    }

    .eb-arrow-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        background-color: var(--lime);
        color: var(--ink-black);
        border: var(--border-hard);
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.15s;
    }

    .eb-arrow-btn:hover {
        transform: translate(-2px, -2px);
    }

    /* ================= TARJETAS DE PRODUCTOS CON IMAGEN ================= */
    .eb-shelf-section {
        background-color: var(--bg-stone-dark);
        border-top: var(--border-hard);
        border-bottom: var(--border-hard);
    }

    .eb-products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .eb-product-card {
        border: var(--border-hard);
        background: var(--white);
        display: flex;
        flex-direction: column;
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .eb-product-card:hover {
        transform: translate(-3px, -3px);
        box-shadow: 6px 6px 0 var(--ink-black);
    }

    .eb-product-media {
        position: relative;
        height: 230px;
        border-bottom: var(--border-hard);
        overflow: hidden;
        background: #141414;
    }

    .eb-product-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }

    .eb-product-card:hover .eb-product-media img {
        transform: scale(1.05);
    }

    .eb-stock-tag {
        background: var(--lime);
        color: var(--ink-black);
        border: 1px solid var(--ink-black);
        font-size: 0.65rem;
        font-weight: 700;
        padding: 0.22rem 0.55rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .eb-stock-tag.out {
        background: var(--coral);
        color: var(--white);
    }

    .eb-product-info {
        padding: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex: 1;
        background: var(--bg-stone);
    }

    .eb-product-info h3 {
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }

    .eb-product-price {
        font-family: 'Archivo Black', sans-serif;
        font-size: 1.2rem;
    }

    .eb-product-add-btn {
        width: 100%;
        background: var(--ink-black);
        color: var(--white);
        border: none;
        border-top: var(--border-hard);
        padding: 0.9rem 1.25rem;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: background-color 0.2s, color 0.2s;
    }

    .eb-product-add-btn:hover {
        background-color: var(--lime);
        color: var(--ink-black);
    }

    /* ================= BOLSA / CARRITO ================= */
    .eb-bag-box {
        border: var(--border-hard);
        background: var(--white);
        padding: 2rem;
        box-shadow: 6px 6px 0 var(--ink-black);
    }

    .eb-bag-grid {
        display: grid;
        grid-template-columns: 1.35fr 0.85fr;
        gap: 2rem;
        align-items: start;
    }

    @media (max-width: 920px) {
        .eb-bag-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- 1. SERVICIOS DE BARBERÍA -->
<div class="eb-page-wrap">
    <div class="eb-head-row">
        <div>
            <span class="eb-kicker">LO QUE HACEMOS</span>
            <h1 class="eb-title-xl">ELIGE TU <span>RITUAL.</span></h1>
        </div>
        <p class="eb-sub-note">
            Sin paquetes confusos. Elige el corte o servicio que necesitas y reserva tu silla al instante.
            <button type="button" class="eb-help-inline" onclick="abrirAyudaContextual('servicios')" title="Ayuda">?</button>
        </p>
    </div>

    @if ($servicios->count() > 0)
        @php
            $fotosServicios = [
                'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=800&q=80',
            ];
        @endphp

        <div class="eb-rituals-grid">
            @foreach ($servicios as $index => $servicio)
                @php
                    $nombreServ = mb_strtolower($servicio->nombre);
                    if (!empty($servicio->imagen)) {
                        $imgServicio = asset('storage/' . $servicio->imagen);
                    } elseif (str_contains($nombreServ, 'fade') || str_contains($nombreServ, 'desvanecido')) {
                        $imgServicio = $fotosServicios[1];
                    } elseif (str_contains($nombreServ, 'barba') && !str_contains($nombreServ, 'corte')) {
                        $imgServicio = $fotosServicios[2];
                    } elseif (str_contains($nombreServ, 'paquete') || str_contains($nombreServ, 'completo')) {
                        $imgServicio = $fotosServicios[3];
                    } else {
                        $imgServicio = $fotosServicios[$index % count($fotosServicios)];
                    }
                @endphp

                <div class="eb-ritual-card">
                    <div class="eb-ritual-media">
                        <img src="{{ $imgServicio }}" alt="{{ $servicio->nombre }}">
                        <div class="eb-ritual-top-tag">
                            <span class="eb-num-pill">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @if ($index === 2 || str_contains($nombreServ, 'paquete'))
                                <span class="eb-ritual-badge">MÁS PEDIDO</span>
                            @endif
                        </div>
                    </div>

                    <div class="eb-ritual-body">
                        <div>
                            <h3>{{ $servicio->nombre }}</h3>
                            <p>{{ $servicio->descripcion }}</p>
                        </div>

                        <div class="eb-ritual-footer">
                            <span class="eb-ritual-time">{{ $servicio->duracion_minutos }} MIN</span>
                            <span class="eb-ritual-price">${{ number_format($servicio->precio, 0) }} MXN</span>
                            @if (!$esAdmin)
                                <a href="{{ route('citas', ['servicio' => $servicio->id]) }}" class="eb-arrow-btn" title="Reservar este servicio">↗</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No hay servicios disponibles por el momento.</p>
    @endif
</div>

<!-- 2. PRODUCTOS EN SUCURSAL ("EL ESTANTE") -->
<div class="eb-shelf-section" id="productos">
    <div class="eb-page-wrap">
        <div class="eb-head-row">
            <div>
                <span class="eb-kicker">EL ESTANTE</span>
                <h2 class="eb-title-xl">BUEN PELO. <span>TODOS LOS DÍAS.</span></h2>
            </div>
            <p class="eb-sub-note">
                Fórmulas directas hechas para trabajar. Apártalas en tu bolsa y recógelas directo en sucursal.
            </p>
        </div>

        @if ($productos->count() > 0)
            @php
                $fotosProductos = [
                    'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1597854710119-a5a38aaae0b5?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=800&q=80',
                ];
            @endphp

            <div class="eb-products-grid">
                @foreach ($productos as $index => $producto)
                    @php
                        $nombreProd = mb_strtolower($producto->nombre);
                        if (!empty($producto->imagen)) {
                            $imgProducto = asset('storage/' . $producto->imagen);
                        } elseif (str_contains($nombreProd, 'cera') || str_contains($nombreProd, 'pomada')) {
                            $imgProducto = $fotosProductos[0];
                        } elseif (str_contains($nombreProd, 'gel')) {
                            $imgProducto = $fotosProductos[1];
                        } elseif (str_contains($nombreProd, 'aceite') || str_contains($nombreProd, 'barba')) {
                            $imgProducto = $fotosProductos[2];
                        } else {
                            $imgProducto = $fotosProductos[$index % count($fotosProductos)];
                        }

                        $enCarrito = $carrito[$producto->id]['cantidad'] ?? 0;
                        $stockRestante = max(0, (int) $producto->stock - $enCarrito);
                        $tieneStock = $producto->disponible && $stockRestante > 0;
                    @endphp

                    <div class="eb-product-card">
                        <div class="eb-product-media">
                            <img src="{{ $imgProducto }}" alt="{{ $producto->nombre }}">
                            <div class="eb-ritual-top-tag">
                                <span class="eb-num-pill">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="eb-stock-tag {{ $tieneStock ? '' : 'out' }}">
                                    @if (!$producto->disponible || $producto->stock <= 0)
                                        AGOTADO
                                    @elseif ($stockRestante === 1)
                                        QUEDA 1 UNIDAD
                                    @else
                                        QUEDAN {{ $stockRestante }} UNIDADES
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="eb-product-info">
                            <div>
                                <h3>{{ $producto->nombre }}</h3>
                                <span style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: {{ $tieneStock ? 'var(--ink-muted)' : 'var(--coral)' }};">
                                    @if (!$producto->disponible || $producto->stock <= 0)
                                        Sin existencias en sucursal
                                    @elseif ($stockRestante === 0)
                                        Ya apartaste el límite disponible
                                    @else
                                        {{ $stockRestante }} {{ $stockRestante === 1 ? 'pieza disponible' : 'piezas disponibles' }}
                                    @endif
                                </span>
                            </div>
                            <span class="eb-product-price">${{ number_format($producto->precio, 0) }}</span>
                        </div>

                        @if ($esAdmin)
                            <div class="eb-product-add-btn" style="background: #2b2b28; cursor: default;">
                                <span>STOCK EN TIENDA: {{ $producto->stock }} PZS</span>
                                <span>●</span>
                            </div>
                        @elseif (!$tieneStock)
                            <div class="eb-product-add-btn" style="background: #7c7b76; cursor: not-allowed;">
                                <span>{{ ($producto->disponible && $producto->stock > 0) ? 'LÍMITE DE STOCK EN BOLSA' : 'NO DISPONIBLE' }}</span>
                                <span>✕</span>
                            </div>
                        @elseif (auth()->check())
                            <form method="POST" action="{{ route('carrito.agregar', $producto) }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="eb-product-add-btn">
                                    <span>AÑADIR A LA BOLSA</span>
                                    <span>+</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="eb-product-add-btn" style="text-decoration: none;">
                                <span>INICIA SESIÓN PARA APARTAR</span>
                                <span>→</span>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p>No hay productos registrados.</p>
        @endif
    </div>
</div>

<!-- 3. BOLSA DE APARTADOS (CARRITO DE COMPRAS SOLO PARA CLIENTES) -->
@if (!$esAdmin)
<div class="eb-page-wrap" id="carrito">
    <div class="eb-head-row">
        <div>
            <span class="eb-kicker">TU BOLSA DE APARTADOS</span>
            <h2 class="eb-title-xl">CARRITO <span>({{ count($carrito) }} {{ count($carrito) === 1 ? 'ARTÍCULO' : 'ARTÍCULOS' }}).</span></h2>
        </div>
        <p class="eb-sub-note">
            Aparta tus productos sin pago en línea y liquídalos al recogerlos en barbería.
        </p>
    </div>

    <div class="eb-bag-box">
        @guest
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <p style="font-size: 1rem; margin: 0;">Inicia sesión con tu cuenta de cliente para apartar productos y recogerlos en sucursal.</p>
                <a href="{{ route('login') }}" class="eb-cta-lime" style="text-decoration: none;">INICIAR SESIÓN ↗</a>
            </div>
        @else
            @if (count($carrito) > 0)
                <div class="eb-bag-grid">
                    <div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cant.</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($carrito as $id => $item)
                                    <tr>
                                        <td><strong>{{ $item['nombre'] }}</strong></td>
                                        <td>${{ number_format($item['precio'], 2) }}</td>
                                        <td>{{ $item['cantidad'] }}</td>
                                        <td><strong>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</strong></td>
                                        <td>
                                            <form method="POST" action="{{ route('carrito.eliminar', $id) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" style="padding: 0.4rem 0.7rem; font-size: 0.7rem;">Quitar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-top: 1rem;">
                            <p style="font-size: 1.15rem;">
                                <strong>Total a pagar en sucursal: ${{ number_format($totalCarrito, 2) }} MXN</strong>
                            </p>

                            <form method="POST" action="{{ route('carrito.vaciar') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="background: var(--coral); color: #fff;">Vaciar bolsa</button>
                            </form>
                        </div>
                    </div>

                    <div>
                        @if ($errors->any())
                            <aside role="alert" style="margin-top: 0;">
                                <strong>{{ $errors->first() }}</strong>
                            </aside>
                        @endif

                        <form method="POST" action="{{ route('carrito.confirmar') }}">
                            @csrf
                            <fieldset style="margin: 0; background: var(--bg-stone);">
                                <legend>Confirmar apartado</legend>

                                <p style="margin-bottom: 1rem;">
                                    <label for="cliente_nombre">Nombre completo:</label><br>
                                    <input type="text" id="cliente_nombre" name="cliente_nombre" value="{{ old('cliente_nombre', Auth::user()?->name) }}" required placeholder="Tu nombre">
                                </p>

                                <p style="margin-bottom: 1.25rem;">
                                    <label for="cliente_telefono">Teléfono / WhatsApp (10 dígitos):</label><br>
                                    <input type="tel" id="cliente_telefono" name="cliente_telefono" value="{{ old('cliente_telefono', Auth::user()?->telefono) }}" required maxlength="10" minlength="10" pattern="[0-9]{10}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="10 dígitos (Ej. 9911234567)">
                                </p>

                                <button type="submit" class="eb-cta-lime" style="width: 100%; justify-content: center;">
                                    CONFIRMAR PEDIDO ↗
                                </button>
                            </fieldset>
                        </form>
                    </div>
                </div>
            @else
                <p style="font-size: 1rem;">Tu bolsa está vacía. Selecciona <strong>Añadir a la bolsa +</strong> en cualquiera de los productos de arriba para apartarlo.</p>
            @endif
        @endguest
    </div>
</div>
@endif
@endsection
