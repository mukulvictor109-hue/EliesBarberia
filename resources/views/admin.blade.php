@extends('layouts.app')

@section('titulo', "Panel de Administración - Eliel's Barber")
@section('subtitulo', 'Control de citas, horarios, personal y catálogo')

@section('contenido')
    <section>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2>Bienvenido, {{ auth()->user()->name }}</h2>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </div>

        <livewire:panel-admin />
    </section>
@endsection
