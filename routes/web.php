<?php

use App\Models\Barbero;
use App\Models\Configuracion;
use App\Models\Producto;
use App\Models\Servicio;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $horarioSemana = Configuracion::where('clave', 'horario_semana')->value('valor') ?? 'Lunes a Sábado: 10:00 AM - 8:00 PM';
    $horarioDomingo = Configuracion::where('clave', 'horario_domingo')->value('valor') ?? 'Domingos: 11:00 AM - 5:00 PM';

    return view('inicio', compact('horarioSemana', 'horarioDomingo'));
})->name('inicio');

Route::get('/servicios', function () {
    $servicios = Servicio::where('activo', true)->get();
    $productos = Producto::all();

    return view('servicios', compact('servicios', 'productos'));
})->name('servicios');

Route::get('/barberos', function () {
    $barberos = Barbero::where('activo', true)->get();

    return view('barberos', compact('barberos'));
})->name('barberos');

Route::get('/citas', function () {
    return view('citas');
})->name('citas');
