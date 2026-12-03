<?php

use App\Models\Barbero;
use App\Models\Configuracion;
use App\Models\Producto;
use App\Models\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

// Rutas de autenticación y Panel de Administración
Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {
    $credenciales = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credenciales)) {
        $request->session()->regenerate();
        return redirect()->intended(route('admin'));
    }

    return back()->withErrors([
        'email' => 'El correo o la contraseña no son correctos.',
    ])->onlyInput('email');
})->name('login.post');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('inicio');
})->name('logout');

Route::get('/admin', function () {
    return view('admin');
})->name('admin')->middleware('auth');
