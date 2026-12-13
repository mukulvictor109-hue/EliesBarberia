@extends('layouts.app')

@section('titulo', "Panel de Administración - Eliel's Barber")
@section('subtitulo', 'Control de citas, horarios, personal y catálogo')

@section('contenido')
    <div style="max-width: 1320px; margin: 0 auto; padding: 2rem 1.5rem;">
        <section>
            <h2 class="no-print">Bienvenido, {{ auth()->user()->name }}</h2>

            <livewire:panel-admin />
        </section>

        <section class="no-print" style="margin-top: 3rem;">
            <h2>Pedidos de Productos Apartados</h2>

            @if (session('mensaje_exito'))
                <aside role="alert">
                    <p><strong>{{ session('mensaje_exito') }}</strong></p>
                </aside>
            @endif

            @php
                $pedidos = \App\Models\Pedido::latest()->get();
            @endphp

            @if ($pedidos->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Teléfono</th>
                            <th>Productos</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pedidos as $pedido)
                            <tr>
                                <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <strong>{{ $pedido->cliente_nombre }}</strong>
                                    @if ($pedido->cliente_email)
                                        <br><small>{{ $pedido->cliente_email }}</small>
                                    @endif
                                </td>
                                <td>{{ $pedido->cliente_telefono }}</td>
                                <td>{{ $pedido->detalle_productos }}</td>
                                <td><strong>${{ number_format($pedido->total, 2) }} MXN</strong></td>
                                <td><span class="duracion">{{ $pedido->estado }}</span></td>
                                <td>
                                    @if ($pedido->estado !== 'Entregado')
                                        <form method="POST" action="{{ route('admin.pedidos.entregar', $pedido) }}" style="display: inline;">
                                            @csrf
                                            <button type="submit">Entregado</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.pedidos.eliminar', $pedido) }}" style="display: inline;">
                                        @csrf
                                        <button type="submit">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No hay pedidos de productos registrados todavía.</p>
            @endif
        </section>
    </div>
@endsection
