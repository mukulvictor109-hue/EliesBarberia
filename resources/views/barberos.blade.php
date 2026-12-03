@extends('layouts.app')

@section('titulo', "Nuestros Barberos - Eliel's Barber")
@section('subtitulo', 'Conoce al equipo y sus horarios de atención')

@section('contenido')
    <section>
        <h2>Equipo de Barberos</h2>

        @forelse ($barberos as $barbero)
            <article>
                <h3>{{ $barbero->nombre }}</h3>
                <p><strong>{{ $barbero->puesto }}</strong></p>
                <p>Especialidad: {{ $barbero->especialidad }}</p>
                <p>Horario: <span class="duracion">{{ $barbero->horario }}</span></p>
                <p>
                    <a href="{{ route('citas', ['barbero' => $barbero->id]) }}">Agendar con {{ $barbero->nombre }}</a>
                </p>
            </article>
        @empty
            <p>No hay barberos activos registrados.</p>
        @endforelse
    </section>
@endsection

