<?php

use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\Evidencia;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', function () {
    $horarioSemana = Configuracion::where('clave', 'horario_semana')->value('valor') ?? 'Lunes a Sábado: 10:00 AM - 8:00 PM';
    $horarioDomingo = Configuracion::where('clave', 'horario_domingo')->value('valor') ?? 'Domingos: 11:00 AM - 5:00 PM';
    $direccion = Configuracion::where('clave', 'direccion_sucursal')->value('valor') ?? 'Calle Principal #123, Centro';
    $mapaUrl = Configuracion::where('clave', 'mapa_url')->value('valor');
    $evidencias = Evidencia::latest()->get();

    return view('inicio', compact('horarioSemana', 'horarioDomingo', 'direccion', 'mapaUrl', 'evidencias'));
})->name('inicio');

Route::get('/terminos', function () {
    return view('terminos');
})->name('terminos');

Route::post('/terminos/aceptar', function (Request $request) {
    $request->validate([
        'acepto_terminos' => 'accepted',
    ], [
        'acepto_terminos.accepted' => 'Debes marcar la casilla para aceptar los Términos y Condiciones.',
    ]);

    if (Auth::check()) {
        Auth::user()->update([
            'acepto_terminos_at' => now(),
        ]);

        if (empty(Auth::user()->telefono)) {
            return redirect()->route('mi-cuenta')->with('mensaje', '¡Términos aceptados! Guarda tu número de WhatsApp (10 dígitos) para agilizar tus citas y pedidos.');
        }
    }

    return redirect()->route('inicio')->with('mensaje', '¡Gracias! Has aceptado los Términos y Condiciones de Eliel\'s Barber Shop.');
})->middleware('auth')->name('terminos.aceptar');

Route::get('/servicios', function () {
    $servicios = Servicio::where('activo', true)->get();
    $productos = Producto::all();

    return view('servicios', compact('servicios', 'productos'));
})->name('servicios');

Route::get('/barberos', function () {
    $barberos = Barbero::where('activo', true)->get();

    return view('barberos', compact('barberos'));
})->name('barberos');

// Citas: solo clientes autenticados (el admin es redirigido a su panel)
Route::get('/citas', function () {
    if (Auth::user()->role === 'admin' || Auth::user()->email === 'admin@elielsbarber.com') {
        return redirect()->route('admin')->with('mensaje_exito', 'Como administrador gestionas las citas desde tu panel.');
    }

    return view('citas');
})->name('citas')->middleware('auth');

// Carrito de compras y cuenta unificada: solo clientes autenticados
Route::middleware('auth')->group(function () {
    Route::post('/carrito/agregar/{producto}', function (Producto $producto) {
        if (Auth::user()->role === 'admin' || Auth::user()->email === 'admin@elielsbarber.com') {
            return redirect()->route('admin')->with('mensaje_exito', 'La cuenta de administrador no realiza compras.');
        }

        if (!$producto->disponible || $producto->stock <= 0) {
            return back()->with('mensaje', "Lo sentimos, \"{$producto->nombre}\" está agotado.");
        }

        $carrito = session()->get('carrito', []);
        $cantidadActual = $carrito[$producto->id]['cantidad'] ?? 0;

        if ($cantidadActual + 1 > $producto->stock) {
            return back()->with('mensaje', "Solo quedan {$producto->stock} unidades disponibles de \"{$producto->nombre}\".");
        }

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad']++;
        } else {
            $carrito[$producto->id] = [
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
            ];
        }

        session()->put('carrito', $carrito);

        return back()->with('mensaje', "Se agregó \"{$producto->nombre}\" al carrito.");
    })->name('carrito.agregar');

    Route::post('/carrito/eliminar/{id}', function ($id) {
        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }

        return back()->with('mensaje', 'Producto eliminado del carrito.');
    })->name('carrito.eliminar');

    Route::post('/carrito/vaciar', function () {
        session()->forget('carrito');

        return back()->with('mensaje', 'Se vació el carrito.');
    })->name('carrito.vaciar');

    Route::post('/carrito/confirmar', function (Request $request) {
        if (Auth::user()->role === 'admin' || Auth::user()->email === 'admin@elielsbarber.com') {
            return redirect()->route('admin');
        }

        $carrito = session()->get('carrito', []);

        if (empty($carrito)) {
            return back()->with('mensaje', 'Tu carrito está vacío.');
        }

        $request->validate([
            'cliente_nombre' => 'required|string|max:120',
            'cliente_telefono' => 'required|digits:10',
        ], [
            'cliente_telefono.digits' => 'El número de teléfono debe tener exactamente 10 dígitos.',
        ]);

        foreach ($carrito as $prodId => $item) {
            $prodDb = Producto::find($prodId);
            if (!$prodDb || !$prodDb->disponible || $prodDb->stock < $item['cantidad']) {
                $disponibles = $prodDb ? $prodDb->stock : 0;
                return back()->with('mensaje', "Stock insuficiente para \"{$item['nombre']}\". Solo quedan {$disponibles} disponibles.");
            }
        }

        $lineas = [];
        $total = 0;

        foreach ($carrito as $prodId => $item) {
            $subtotal = $item['precio'] * $item['cantidad'];
            $total += $subtotal;
            $lineas[] = "{$item['cantidad']}x {$item['nombre']} ($" . number_format($subtotal, 2) . ")";

            $prodDb = Producto::find($prodId);
            if ($prodDb) {
                $nuevoStock = max(0, $prodDb->stock - $item['cantidad']);
                $prodDb->update([
                    'stock' => $nuevoStock,
                    'disponible' => $nuevoStock > 0,
                ]);
            }
        }

        if (empty(Auth::user()->telefono)) {
            Auth::user()->update(['telefono' => $request->cliente_telefono]);
        }

        Pedido::create([
            'user_id' => Auth::id(),
            'cliente_nombre' => $request->cliente_nombre,
            'cliente_email' => Auth::user()?->email,
            'cliente_telefono' => $request->cliente_telefono,
            'detalle_productos' => implode(' | ', $lineas),
            'total' => $total,
            'estado' => 'Pendiente',
        ]);

        session()->forget('carrito');

        return back()->with('mensaje', '¡Pedido apartado con éxito! Pasa a recogerlo y pagarlo en sucursal.');
    })->name('carrito.confirmar');

    Route::get('/mi-cuenta', function () {
        if (Auth::user()->role === 'admin' || Auth::user()->email === 'admin@elielsbarber.com') {
            return redirect()->route('admin');
        }

        $userId = Auth::id();

        $citasActivas = Cita::with(['barbero', 'servicio'])
            ->where('user_id', $userId)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->get();

        $pedidosPendientes = Pedido::where('user_id', $userId)
            ->where('estado', 'Pendiente')
            ->latest()
            ->get();

        $historialCitas = Cita::with(['barbero', 'servicio'])
            ->where('user_id', $userId)
            ->whereIn('estado', ['completada', 'cancelada'])
            ->orderBy('fecha', 'desc')
            ->get();

        $historialPedidos = Pedido::where('user_id', $userId)
            ->where('estado', '!=', 'Pendiente')
            ->latest()
            ->get();

        return view('mi-cuenta', compact(
            'citasActivas',
            'pedidosPendientes',
            'historialCitas',
            'historialPedidos'
        ));
    })->name('mi-cuenta');

    Route::post('/mi-cuenta/telefono', function (Request $request) {
        $request->validate([
            'telefono' => 'required|digits:10',
        ], [
            'telefono.required' => 'Ingresa tu número de teléfono o WhatsApp.',
            'telefono.digits' => 'El número debe tener exactamente 10 dígitos numéricos.',
        ]);

        Auth::user()->update([
            'telefono' => $request->telefono,
        ]);

        return back()->with('mensaje', 'Tu número de teléfono quedó guardado en tu cuenta.');
    })->name('mi-cuenta.telefono');
});

// Rutas de autenticación de Clientes (solo Google)
Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('guest');

// Ruta privada exclusiva para acceso de Administrador (limitada a 5 intentos por minuto)
Route::get('/acceso-admin', function () {
    return view('admin-login');
})->name('admin.login')->middleware('guest');

Route::post('/acceso-admin', function (Request $request) {
    $credenciales = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credenciales)) {
        $user = Auth::user();

        if ($user->role !== 'admin' && $user->email !== 'admin@elielsbarber.com') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Esta cuenta no tiene permisos de administración.',
            ]);
        }

        if (is_null($user->acepto_terminos_at)) {
            $user->update(['acepto_terminos_at' => now()]);
        }

        $request->session()->regenerate();
        return redirect()->intended(route('admin'));
    }

    return back()->withErrors([
        'email' => 'El correo o la contraseña no son correctos.',
    ])->onlyInput('email');
})->middleware('throttle:5,1')->name('admin.login.post');

// Autenticación con Google (Clientes)
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();

    $user = User::updateOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
        ]
    );

    Auth::login($user);
    request()->session()->regenerate();

    if ($user->role === 'admin' || $user->email === 'admin@elielsbarber.com') {
        if (is_null($user->acepto_terminos_at)) {
            $user->update(['acepto_terminos_at' => now()]);
        }

        return redirect()->route('admin');
    }

    if (is_null($user->acepto_terminos_at)) {
        return redirect()->route('terminos')->with('mensaje', 'Antes de continuar, revisa y acepta los Términos y Condiciones (solo se pedirá una vez).');
    }

    if (empty($user->telefono)) {
        return redirect()->route('mi-cuenta')->with('mensaje', '¡Bienvenido! Guarda tu número de WhatsApp (10 dígitos) para agilizar tus citas y pedidos.');
    }

    return redirect()->route('inicio');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('inicio');
})->name('logout');

// Rutas exclusivas de Administrador
Route::middleware('auth')->group(function () {
    Route::get('/admin', function () {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            return redirect()->route('inicio');
        }

        return view('admin');
    })->name('admin');

    Route::post('/admin/seguridad', function (Request $request) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . Auth::id(),
            'password_actual' => 'required',
            'password_nueva' => 'nullable|string|min:8|confirmed',
        ], [
            'password_nueva.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password_nueva.confirmed' => 'La confirmación de la nueva contraseña no coincide.',
        ]);

        if (!Hash::check($request->password_actual, Auth::user()->password)) {
            return back()->withErrors(['password_actual' => 'La contraseña actual no es correcta.']);
        }

        $datos = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'admin',
        ];

        if ($request->filled('password_nueva')) {
            $datos['password'] = Hash::make($request->password_nueva);
        }

        Auth::user()->update($datos);

        return back()->with('mensaje_exito', 'Credenciales de administrador actualizadas correctamente.');
    })->name('admin.seguridad');

    Route::post('/admin/servicios/{servicio}/foto', function (Request $request, Servicio $servicio) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

        $request->validate([
            'imagen' => 'required|image|max:10240',
        ]);

        $rutaImagen = $request->file('imagen')->store('servicios', 'public');
        $servicio->update(['imagen' => $rutaImagen]);

        return back()->with('mensaje_exito', 'Foto del servicio actualizada correctamente.');
    })->name('admin.servicios.foto');

    Route::post('/admin/productos/{producto}/foto', function (Request $request, Producto $producto) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

        $request->validate([
            'imagen' => 'required|image|max:10240',
        ]);

        $rutaImagen = $request->file('imagen')->store('productos', 'public');
        $producto->update(['imagen' => $rutaImagen]);

        return back()->with('mensaje_exito', 'Foto del producto actualizada correctamente.');
    })->name('admin.productos.foto');

    Route::post('/admin/barberos/{barbero}/foto', function (Request $request, Barbero $barbero) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

        $request->validate([
            'imagen' => 'required|image|max:10240',
        ]);

        $rutaImagen = $request->file('imagen')->store('barberos', 'public');
        $barbero->update(['foto' => $rutaImagen]);

        return back()->with('mensaje_exito', 'Foto del barbero actualizada correctamente.');
    })->name('admin.barberos.foto');

    Route::post('/admin/evidencias', function (Request $request) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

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
    })->name('admin.evidencias');

    Route::post('/admin/pedidos/{pedido}/entregar', function (Pedido $pedido) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

        $pedido->update(['estado' => 'Entregado']);
        return back()->with('mensaje_exito', 'Pedido marcado como entregado.');
    })->name('admin.pedidos.entregar');

    Route::post('/admin/pedidos/{pedido}/eliminar', function (Pedido $pedido) {
        if (Auth::user()->role !== 'admin' && Auth::user()->email !== 'admin@elielsbarber.com') {
            abort(403);
        }

        $pedido->delete();
        return back()->with('mensaje_exito', 'Pedido eliminado.');
    })->name('admin.pedidos.eliminar');
});
