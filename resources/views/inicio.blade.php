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
        <h3>Horario General de Sucursal</h3>
        <p>{{ $horarioSemana }}</p>
        <p>{{ $horarioDomingo }}</p>
    </aside>
@endsection
