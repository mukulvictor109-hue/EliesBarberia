@extends('layouts.app')

@section('titulo', "Eliel's Barber - Inicio")

@section('contenido')
    <section>
        <h2>Reserva tu lugar sin esperas</h2>
        <p>
            Consulta nuestro catálogo de cortes, elige a tu barbero de confianza
            y asegura tu horario al instante sin depender de mensajes por WhatsApp.
        </p>
        <p>
            <a href="{{ route('citas') }}">Agendar mi cita ahora</a>
        </p>
    </section>

    <aside>
        <h3>Horario y Ubicación</h3>
        <p>{{ $horarioSemana }}</p>
        <p>{{ $horarioDomingo }}</p>
        <p><strong>Dirección:</strong> {{ $direccion }}</p>
        @if ($mapaUrl)
            <p><a href="{{ $mapaUrl }}" target="_blank" rel="noopener">Ver ubicación en Google Maps</a></p>
        @endif
    </aside>

    @if ($evidencias->count() > 0)
        <section>
            <h2>Galería de Cortes (Evidencia de Nuestro Trabajo)</h2>
            @foreach ($evidencias as $foto)
                <article>
                    <h3>{{ $foto->titulo }}</h3>
                    @if ($foto->descripcion)
                        <p>{{ $foto->descripcion }}</p>
                    @endif
                    <p>
                        <img src="{{ asset('storage/' . $foto->imagen) }}" alt="{{ $foto->titulo }}" style="max-width: 100%; width: 320px; border: 3px solid #000;">
                    </p>
                </article>
            @endforeach
        </section>
    @endif
@endsection
