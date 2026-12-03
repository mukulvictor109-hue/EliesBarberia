@extends('layouts.app')

@section('titulo', "Servicios y Productos - Eliel's Barber")
@section('subtitulo', 'Catálogo de cortes, tratamientos y cuidado personal')

@section('contenido')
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
            </article>
        @empty
            <p>No hay productos registrados.</p>
        @endforelse
    </section>
@endsection
