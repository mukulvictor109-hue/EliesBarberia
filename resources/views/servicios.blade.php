@extends('layouts.app')

@section('titulo', "Servicios y Productos - Eliel's Barber")
@section('subtitulo', 'Catálogo de cortes, tratamientos y cuidado personal')

@section('contenido')
    @php
        $carrito = session('carrito', []);
        $totalCarrito = 0;
        foreach ($carrito as $item) {
            $totalCarrito += $item['precio'] * $item['cantidad'];
        }
    @endphp

    <section>
        <h2>Servicios de Barbería</h2>

        @forelse ($servicios as $servicio)
            <article>
                <h3>{{ $servicio->nombre }}</h3>
                <p>{{ $servicio->descripcion }}</p>
                <p>
                    <strong>${{ number_format($servicio->precio, 2) }} MXN</strong> ·
                    <span class="duracion">{{ $servicio->duracion_minutos }} min</span>
                </p>
                <p>
                    <a href="{{ route('citas', ['servicio' => $servicio->id]) }}">Reservar este servicio</a>
                </p>
            </article>
        @empty
            <p>No hay servicios disponibles por el momento.</p>
        @endforelse
    </section>

    <section>
        <h2>Productos en Sucursal</h2>

        @forelse ($productos as $producto)
            <article>
                <h3>{{ $producto->nombre }}</h3>
                <p><strong>${{ number_format($producto->precio, 2) }} MXN</strong></p>
                <p>
                    @if ($producto->disponible)
                        <span class="duracion">Disponible en tienda</span>
                    @else
                        <span>Agotado temporalmente</span>
                    @endif
                </p>

                @if ($producto->disponible)
                    <form method="POST" action="{{ route('carrito.agregar', $producto) }}">
                        @csrf
                        <button type="submit">Agregar al carrito</button>
                    </form>
                @endif
            </article>
        @empty
            <p>No hay productos registrados.</p>
        @endforelse
    </section>

    <section id="carrito">
        <h2>Carrito de Compras ({{ count($carrito) }} {{ count($carrito) === 1 ? 'producto' : 'productos' }})</h2>

        @if (count($carrito) > 0)
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carrito as $id => $item)
                        <tr>
                            <td>{{ $item['nombre'] }}</td>
                            <td>${{ number_format($item['precio'], 2) }}</td>
                            <td>{{ $item['cantidad'] }}</td>
                            <td><strong>${{ number_format($item['precio'] * $item['cantidad'], 2) }}</strong></td>
                            <td>
                                <form method="POST" action="{{ route('carrito.eliminar', $id) }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p><strong>Total a pagar en sucursal: ${{ number_format($totalCarrito, 2) }} MXN</strong></p>

            <form method="POST" action="{{ route('carrito.vaciar') }}" style="margin-bottom: 1.5rem;">
                @csrf
                <button type="submit">Vaciar carrito</button>
            </form>

            @if ($errors->any())
                <aside role="alert">
                    <strong>{{ $errors->first() }}</strong>
                </aside>
            @endif

            <form method="POST" action="{{ route('carrito.confirmar') }}">
                @csrf
                <fieldset>
                    <legend>Confirmar apartado para recoger en tienda</legend>

                    <p>
                        <label for="cliente_nombre">Nombre completo:</label><br>
                        <input type="text" id="cliente_nombre" name="cliente_nombre" value="{{ old('cliente_nombre', Auth::user()?->name) }}" required placeholder="Tu nombre">
                    </p>

                    <p>
                        <label for="cliente_telefono">Teléfono / WhatsApp:</label><br>
                        <input type="tel" id="cliente_telefono" name="cliente_telefono" value="{{ old('cliente_telefono') }}" required placeholder="Ej. 991 123 4567">
                    </p>

                    <p>
                        <button type="submit">Confirmar Pedido</button>
                    </p>
                </fieldset>
            </form>
        @else
            <p>Tu carrito está vacío. Selecciona productos disponibles arriba para apartarlos.</p>
        @endif
    </section>
@endsection
