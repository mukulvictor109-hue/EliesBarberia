@extends('layouts.app')

@section('titulo', "Agendar Cita - Eliel's Barber")
@section('subtitulo', 'Reserva tu lugar en menos de un minuto')

@section('contenido')
    <section>
        <h2>Agenda tu Cita</h2>
        <livewire:agendar-cita />
    </section>
@endsection
