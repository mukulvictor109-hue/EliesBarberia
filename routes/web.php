<?php

use App\Models\Barbero;
use App\Models\Configuracion;
use App\Models\Producto;
use App\Models\Servicio;
use App\Models\Evidencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $horarioSemana = Configuracion::where('clave', 'horario_semana')->value('valor') ?? 'Lunes a Sábado: 10:00 AM - 8:00 PM';
    $horarioDomingo = Configuracion::where('clave', 'horario_domingo')->value('valor') ?? 'Domingos: 11:00 AM - 5:00 PM';
    $direccion = Configuracion::where('clave', 'direccion_sucursal')->value('valor') ?? 'Calle Principal #123, Centro';
    $mapaUrl = Configuracion::where('clave', 'mapa_url')->value('valor');
    $evidencias = Evidencia::latest()->get();

    return view('inicio', compact('horarioSemana', 'horarioDomingo', 'direccion', 'mapaUrl', 'evidencias'));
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

Route::post('/admin/evidencias', function (Request $request) {
    $request->validate([
        'evidencia_titulo' => 'required|string|max:100',
        'evidencia_descripcion' => 'nullable|string|max:255',
        'evidencia_imagen' => 'required|image|max:10240',
    ]);

    $rutaImagen = $request->file('evidencia_imagen')->store('evidencias', 'public');

    Evidencia::create([
        'titulo' => $request->evidencia_titulo,
        'descripcion' => $request->evidencia_descripcion,
        'imagen' => $rutaImagen,
    ]);

    return back()->with('mensaje_exito', 'Evidencia de corte publicada en la galería.');
})->name('admin.evidencias')->middleware('auth');
