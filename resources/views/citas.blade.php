@extends('layouts.app')

@section('titulo', "Agendar Cita - Eliel's Barber")

@section('contenido')
<div style="max-width: 1120px; margin: 0 auto; padding: 3rem 1.5rem 4.5rem;">
    <div style="margin-bottom: 2.25rem;">
        <span style="display: inline-flex; align-items: center; gap: 0.6rem; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.16em; margin-bottom: 0.65rem;">
            <span style="width: 22px; height: 2px; background: var(--ink-black); display: inline-block;"></span>
            RESERVACIÓN EN LÍNEA
        </span>
        <h1 style="font-size: clamp(2.2rem, 5vw, 3.6rem); line-height: 0.95;">
            AGENDA TU <span style="display: block; font-weight: 400; font-style: italic;">SILLA.</span>
        </h1>
    </div>

    <livewire:agendar-cita />
</div>
@endsection
