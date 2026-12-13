<?php

use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\Evidencia;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Servicio;
use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public $pestana = 'caja';
    public $mensaje = '';

    // Campos de Horarios, Ubicación y Redes Sociales
    public $horario_semana = '';
    public $horario_domingo = '';
    public $direccion_sucursal = '';
    public $mapa_url = '';
    public $red_facebook = '';
    public $red_instagram = '';
    public $red_tiktok = '';

    // Campos de Barbero
    public $barbero_nombre = '';
    public $barbero_puesto = '';
    public $barbero_especialidad = '';
    public $barbero_horario = '';

    // Campos de Servicio
    public $servicio_nombre = '';
    public $servicio_descripcion = '';
    public $servicio_precio = '';
    public $servicio_duracion = 30;

    // Campos de Producto
    public $producto_nombre = '';
    public $producto_precio = '';
    public $producto_stock = 10;
    public $producto_disponible = true;

    // Filtros de Reporte de Ventas
    public $reporte_inicio = '';
    public $reporte_fin = '';

    public function mount()
    {
        if (session('errors')) {
            if (session('errors')->hasAny(['evidencia_titulo', 'evidencia_imagen'])) {
                $this->pestana = 'evidencias';
            } elseif (session('errors')->hasAny(['name', 'email', 'password_actual', 'password_nueva'])) {
                $this->pestana = 'seguridad';
            }
        }

        $hoy = now()->toDateString();
        $this->reporte_inicio = $hoy;
        $this->reporte_fin = $hoy;

        $this->horario_semana = Configuracion::where('clave', 'horario_semana')->value('valor') ?? '';
        $this->horario_domingo = Configuracion::where('clave', 'horario_domingo')->value('valor') ?? '';
        $this->direccion_sucursal = Configuracion::where('clave', 'direccion_sucursal')->value('valor') ?? 'Calle Principal #123, Centro';
        $this->mapa_url = Configuracion::where('clave', 'mapa_url')->value('valor') ?? '';
        $this->red_facebook = Configuracion::where('clave', 'red_facebook')->value('valor') ?? '';
        $this->red_instagram = Configuracion::where('clave', 'red_instagram')->value('valor') ?? '';
        $this->red_tiktok = Configuracion::where('clave', 'red_tiktok')->value('valor') ?? '';
    }

    public function cambiarPestana($nombre)
    {
        $this->pestana = $nombre;
        $this->mensaje = '';
    }

    public function filtrarHoy()
    {
        $hoy = now()->toDateString();
        $this->reporte_inicio = $hoy;
        $this->reporte_fin = $hoy;
    }

    public function filtrarMes()
    {
        $this->reporte_inicio = now()->startOfMonth()->toDateString();
        $this->reporte_fin = now()->endOfMonth()->toDateString();
    }

    // --- CAJA / COBRO UNIFICADO POR CLIENTE ---
    #[Computed]
    public function cuentasPendientes()
    {
        $citasPendientes = Cita::with(['barbero', 'servicio', 'user'])
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->get();

        $pedidosPendientes = Pedido::where('estado', 'Pendiente')
            ->latest()
            ->get();

        $cuentas = [];

        foreach ($citasPendientes as $cita) {
            $llave = $cita->user_id ? 'user_' . $cita->user_id : 'tel_' . preg_replace('/\D/', '', $cita->cliente_telefono);

            if (!isset($cuentas[$llave])) {
                $cuentas[$llave] = [
                    'llave' => $llave,
                    'user_id' => $cita->user_id,
                    'nombre' => $cita->user->name ?? $cita->cliente_nombre,
                    'telefono' => $cita->cliente_telefono,
                    'citas' => collect(),
                    'pedidos' => collect(),
                ];
            }

            $cuentas[$llave]['citas']->push($cita);
        }

        foreach ($pedidosPendientes as $pedido) {
            $llave = $pedido->user_id ? 'user_' . $pedido->user_id : 'tel_' . preg_replace('/\D/', '', $pedido->cliente_telefono);

            if (!isset($cuentas[$llave])) {
                $usuarioPedido = $pedido->user_id ? User::find($pedido->user_id) : null;
                $cuentas[$llave] = [
                    'llave' => $llave,
                    'user_id' => $pedido->user_id,
                    'nombre' => $usuarioPedido->name ?? $pedido->cliente_nombre,
                    'telefono' => $pedido->cliente_telefono,
                    'citas' => collect(),
                    'pedidos' => collect(),
                ];
            }

            $cuentas[$llave]['pedidos']->push($pedido);
        }

        return collect($cuentas)->map(function ($cuenta) {
            $subtotalCitas = $cuenta['citas']->sum(fn($c) => $c->servicio->precio ?? 0);
            $subtotalPedidos = $cuenta['pedidos']->sum('total');
            $cuenta['subtotal_citas'] = $subtotalCitas;
            $cuenta['subtotal_pedidos'] = $subtotalPedidos;
            $cuenta['total_unificado'] = $subtotalCitas + $subtotalPedidos;
            return $cuenta;
        })->values();
    }

    public function liquidarCuentaUnificada($llave)
    {
        $cuenta = $this->cuentasPendientes->firstWhere('llave', $llave);

        if (!$cuenta) {
            return;
        }

        foreach ($cuenta['citas'] as $cita) {
            $cita->update(['estado' => 'completada']);
        }

        foreach ($cuenta['pedidos'] as $pedido) {
            $pedido->update(['estado' => 'Entregado']);
        }

        $this->mensaje = "Cuenta de {$cuenta['nombre']} liquidada por $" . number_format($cuenta['total_unificado'], 2) . " MXN. Registrada en el Reporte de Ventas.";
    }

    // --- CITAS ---
    #[Computed]
    public function citas()
    {
        return Cita::with(['barbero', 'servicio'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'asc')
            ->get();
    }

    public function cambiarEstadoCita($id, $estado)
    {
        Cita::where('id', $id)->update(['estado' => $estado]);
        $this->mensaje = 'Estado de la cita actualizado.';
    }

    public function eliminarCita($id)
    {
        Cita::destroy($id);
        $this->mensaje = 'Cita eliminada.';
    }

    // --- REPORTES DE VENTAS ---
    #[Computed]
    public function citasCompletadasReporte()
    {
        return Cita::with(['barbero', 'servicio'])
            ->where('estado', 'completada')
            ->whereBetween('fecha', [$this->reporte_inicio, $this->reporte_fin])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'asc')
            ->get();
    }

    #[Computed]
    public function pedidosEntregadosReporte()
    {
        return Pedido::where('estado', 'Entregado')
            ->whereDate('created_at', '>=', $this->reporte_inicio)
            ->whereDate('created_at', '<=', $this->reporte_fin)
            ->latest()
            ->get();
    }

    // --- BARBEROS ---
    #[Computed]
    public function barberos()
    {
        return Barbero::all();
    }

    public function agregarBarbero()
    {
        $this->validate([
            'barbero_nombre' => 'required|string|max:100',
            'barbero_puesto' => 'required|string|max:100',
            'barbero_especialidad' => 'required|string|max:255',
            'barbero_horario' => 'required|string|max:150',
        ]);

        Barbero::create([
            'nombre' => $this->barbero_nombre,
            'puesto' => $this->barbero_puesto,
            'especialidad' => $this->barbero_especialidad,
            'horario' => $this->barbero_horario,
            'activo' => true,
        ]);

        $this->reset(['barbero_nombre', 'barbero_puesto', 'barbero_especialidad', 'barbero_horario']);
        $this->mensaje = 'Barbero agregado correctamente. Ahora puedes subirle su foto abajo.';
    }

    public function toggleBarbero($id)
    {
        $barbero = Barbero::findOrFail($id);
        $barbero->update(['activo' => !$barbero->activo]);
    }

    public function eliminarBarbero($id)
    {
        Barbero::destroy($id);
        $this->mensaje = 'Barbero eliminado.';
    }

    // --- SERVICIOS ---
    #[Computed]
    public function servicios()
    {
        return Servicio::all();
    }

    public function agregarServicio()
    {
        $this->validate([
            'servicio_nombre' => 'required|string|max:100',
            'servicio_descripcion' => 'required|string',
            'servicio_precio' => 'required|numeric|min:0',
            'servicio_duracion' => 'required|integer|min:10',
        ]);

        Servicio::create([
            'nombre' => $this->servicio_nombre,
            'descripcion' => $this->servicio_descripcion,
            'precio' => $this->servicio_precio,
            'duracion_minutos' => $this->servicio_duracion,
            'activo' => true,
        ]);

        $this->reset(['servicio_nombre', 'servicio_descripcion', 'servicio_precio']);
        $this->servicio_duracion = 30;
        $this->mensaje = 'Servicio agregado al catálogo. Ahora puedes subirle su foto abajo.';
    }

    public function toggleServicio($id)
    {
        $servicio = Servicio::findOrFail($id);
        $servicio->update(['activo' => !$servicio->activo]);
    }

    public function eliminarServicio($id)
    {
        Servicio::destroy($id);
        $this->mensaje = 'Servicio eliminado.';
    }

    // --- PRODUCTOS ---
    #[Computed]
    public function productos()
    {
        return Producto::all();
    }

    public function agregarProducto()
    {
        $this->validate([
            'producto_nombre' => 'required|string|max:100',
            'producto_precio' => 'required|numeric|min:0',
            'producto_stock' => 'required|integer|min:0',
        ]);

        Producto::create([
            'nombre' => $this->producto_nombre,
            'precio' => $this->producto_precio,
            'stock' => (int) $this->producto_stock,
            'disponible' => (bool) $this->producto_disponible && ((int) $this->producto_stock > 0),
        ]);

        $this->reset(['producto_nombre', 'producto_precio']);
        $this->producto_stock = 10;
        $this->producto_disponible = true;
        $this->mensaje = 'Producto publicado. Ahora puedes subirle su foto abajo.';
    }

    public function ajustarStock($id, $cambio)
    {
        $producto = Producto::findOrFail($id);
        $nuevoStock = max(0, (int) $producto->stock + (int) $cambio);
        $producto->update([
            'stock' => $nuevoStock,
            'disponible' => $nuevoStock > 0,
        ]);
        $this->mensaje = "Stock de \"{$producto->nombre}\" actualizado a {$nuevoStock} unidades.";
    }

    public function actualizarStockDirecto($id, $valor)
    {
        $producto = Producto::findOrFail($id);
        $nuevoStock = max(0, (int) $valor);
        $producto->update([
            'stock' => $nuevoStock,
            'disponible' => $nuevoStock > 0,
        ]);
        $this->mensaje = "Stock de \"{$producto->nombre}\" guardado en {$nuevoStock} unidades.";
    }

    public function toggleProducto($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update(['disponible' => !$producto->disponible]);
    }

    public function eliminarProducto($id)
    {
        Producto::destroy($id);
        $this->mensaje = 'Producto eliminado.';
    }

    // --- EVIDENCIAS (FOTOS DE CORTES) ---
    #[Computed]
    public function evidencias()
    {
        return Evidencia::latest()->get();
    }

    public function eliminarEvidencia($id)
    {
        Evidencia::destroy($id);
        $this->mensaje = 'Fotografía eliminada de la galería.';
    }

    // --- HORARIOS, UBICACIÓN Y REDES SOCIALES ---
    public function guardarHorarios()
    {
        $this->validate([
            'horario_semana' => 'required|string|max:200',
            'horario_domingo' => 'required|string|max:200',
            'direccion_sucursal' => 'required|string|max:255',
            'mapa_url' => 'nullable|url|max:500',
            'red_facebook' => 'nullable|url|max:500',
            'red_instagram' => 'nullable|url|max:500',
            'red_tiktok' => 'nullable|url|max:500',
        ], [
            'mapa_url.url' => 'El enlace de Google Maps debe empezar con https://',
            'red_facebook.url' => 'El enlace de Facebook debe empezar con https://',
            'red_instagram.url' => 'El enlace de Instagram debe empezar con https://',
            'red_tiktok.url' => 'El enlace de TikTok debe empezar con https://',
        ]);

        Configuracion::updateOrCreate(['clave' => 'horario_semana'], ['valor' => $this->horario_semana]);
        Configuracion::updateOrCreate(['clave' => 'horario_domingo'], ['valor' => $this->horario_domingo]);
        Configuracion::updateOrCreate(['clave' => 'direccion_sucursal'], ['valor' => $this->direccion_sucursal]);
        Configuracion::updateOrCreate(['clave' => 'mapa_url'], ['valor' => $this->mapa_url]);
        Configuracion::updateOrCreate(['clave' => 'red_facebook'], ['valor' => $this->red_facebook]);
        Configuracion::updateOrCreate(['clave' => 'red_instagram'], ['valor' => $this->red_instagram]);
        Configuracion::updateOrCreate(['clave' => 'red_tiktok'], ['valor' => $this->red_tiktok]);

        $this->mensaje = 'Horarios, ubicación y enlaces de redes sociales actualizados.';
    }
};
?>

<div>
    <nav class="admin-tabs-nav" style="margin-bottom: 1.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button type="button" wire:click="cambiarPestana('caja')" style="background-color: var(--lime); color: var(--ink-black);">
            Caja / Cobro Unificado ({{ $this->cuentasPendientes->count() }})
        </button>
        <button type="button" wire:click="cambiarPestana('citas')">Citas ({{ $this->citas->count() }})</button>
        <button type="button" wire:click="cambiarPestana('reportes')">Reporte de Ventas</button>
        <button type="button" wire:click="cambiarPestana('barberos')">Barberos</button>
        <button type="button" wire:click="cambiarPestana('servicios')">Servicios</button>
        <button type="button" wire:click="cambiarPestana('productos')">Productos</button>
        <button type="button" wire:click="cambiarPestana('evidencias')">Evidencias / Cortes</button>
        <button type="button" wire:click="cambiarPestana('horarios')">Horarios, Ubicación y Redes</button>
        <button type="button" wire:click="cambiarPestana('seguridad')">Seguridad Admin</button>
    </nav>

    @if ($mensaje)
        <aside role="alert" class="no-print" style="margin-bottom: 1.5rem;">
            <strong>{{ $mensaje }}</strong>
        </aside>
    @endif

    @if (session('mensaje_exito'))
        <aside role="alert" class="no-print" style="margin-bottom: 1.5rem;">
            <strong>{{ session('mensaje_exito') }}</strong>
        </aside>
    @endif

    @if ($errors->has('imagen'))
        <aside role="alert" class="no-print" style="margin-bottom: 1.5rem;">
            <strong>{{ $errors->first('imagen') }}</strong>
        </aside>
    @endif

    {{-- PESTAÑA 0: CAJA / COBRO UNIFICADO POR CLIENTE --}}
    @if ($pestana === 'caja')
        <h3>Caja · Cuentas Abiertas por Cliente</h3>
        <p style="margin-bottom: 1.5rem; color: var(--ink-muted);">
            Agrupa automáticamente las citas activas y los productos apartados de cada cliente para cobrarlos juntos en sucursal.
        </p>

        @forelse ($this->cuentasPendientes as $cuenta)
            <article style="background: var(--white);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem; border-bottom: var(--border-hard); padding-bottom: 0.85rem; margin-bottom: 1rem;">
                    <div>
                        <h4 style="font-size: 1.3rem; margin-bottom: 0.25rem;">{{ $cuenta['nombre'] }}</h4>
                        <span style="font-size: 0.85rem; color: var(--ink-muted);">Tel: <strong>{{ $cuenta['telefono'] }}</strong></span>
                    </div>

                    <div style="text-align: right;">
                        <small style="display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; color: var(--ink-muted);">Total a cobrar</small>
                        <strong style="font-family: 'Archivo Black', sans-serif; font-size: 1.65rem;">
                            ${{ number_format($cuenta['total_unificado'], 2) }} MXN
                        </strong>
                    </div>
                </div>

                @if ($cuenta['citas']->count() > 0)
                    <div style="margin-bottom: 0.85rem;">
                        <span class="duracion" style="margin-bottom: 0.4rem;">Servicios ({{ $cuenta['citas']->count() }})</span>
                        <ul style="margin-left: 1.2rem; margin-top: 0.35rem;">
                            @foreach ($cuenta['citas'] as $c)
                                <li>
                                    <strong>{{ $c->servicio->nombre ?? 'Servicio' }}</strong> con {{ $c->barbero->nombre ?? 'Barbero' }}
                                    ({{ \Carbon\Carbon::parse($c->fecha)->format('d/m/Y') }} · {{ \Carbon\Carbon::parse($c->hora)->format('h:i A') }})
                                    — <strong>${{ number_format($c->servicio->precio ?? 0, 2) }} MXN</strong>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($cuenta['pedidos']->count() > 0)
                    <div style="margin-bottom: 1rem;">
                        <span class="duracion" style="margin-bottom: 0.4rem;">Productos Apartados ({{ $cuenta['pedidos']->count() }})</span>
                        <ul style="margin-left: 1.2rem; margin-top: 0.35rem;">
                            @foreach ($cuenta['pedidos'] as $p)
                                <li>
                                    {{ $p->detalle_productos }} — <strong>${{ number_format($p->total, 2) }} MXN</strong>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <button type="button" wire:click="liquidarCuentaUnificada('{{ $cuenta['llave'] }}')" class="eb-cta-lime">
                    COBRAR Y LIQUIDAR CUENTA (${{ number_format($cuenta['total_unificado'], 2) }} MXN) ✓
                </button>
            </article>
        @empty
            <p>No hay cuentas pendientes de cobro en este momento.</p>
        @endforelse
    @endif

    {{-- PESTAÑA 1: CITAS --}}
    @if ($pestana === 'citas')
        <h3>Citas Agendadas</h3>
        @forelse ($this->citas as $cita)
            <article>
                <h4>{{ $cita->cliente_nombre }} — Tel: {{ $cita->cliente_telefono }}</h4>
                <p>
                    <strong>Fecha:</strong> {{ $cita->fecha }} |
                    <strong>Hora:</strong> {{ \Carbon\Carbon::parse($cita->hora)->format('h:i A') }} |
                    <strong>Barbero:</strong> {{ $cita->barbero->nombre ?? 'N/A' }} |
                    <strong>Servicio:</strong> {{ $cita->servicio->nombre ?? 'N/A' }}
                </p>
                <p>
                    <strong>Estado actual:</strong> <span class="duracion">{{ strtoupper($cita->estado) }}</span>
                </p>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <button type="button" wire:click="cambiarEstadoCita({{ $cita->id }}, 'confirmada')">Confirmar</button>
                    <button type="button" wire:click="cambiarEstadoCita({{ $cita->id }}, 'completada')">Completada</button>
                    <button type="button" wire:click="cambiarEstadoCita({{ $cita->id }}, 'cancelada')">Cancelar</button>
                    <button type="button" wire:click="eliminarCita({{ $cita->id }})">Eliminar</button>
                </div>
            </article>
        @empty
            <p>Aún no hay citas registradas.</p>
        @endforelse
    @endif

    {{-- PESTAÑA: REPORTE DE VENTAS Y CORTE DE CAJA --}}
    @if ($pestana === 'reportes')
        @php
            $cortesRealizados = $this->citasCompletadasReporte;
            $ventasProductos = $this->pedidosEntregadosReporte;

            $totalCortes = $cortesRealizados->sum(fn($c) => $c->servicio->precio ?? 0);
            $totalProductos = $ventasProductos->sum('total');
            $granTotal = $totalCortes + $totalProductos;
        @endphp

        <style>
            .print-only-header {
                display: none;
            }

            @media print {
                @page {
                    size: letter portrait;
                    margin: 1.2cm;
                }

                body {
                    background: #FFFFFF !important;
                    color: #111111 !important;
                    font-size: 11pt !important;
                }

                header,
                footer,
                .no-print,
                .admin-tabs-nav,
                .eb-help-fab,
                .eb-cookie-banner,
                button,
                fieldset {
                    display: none !important;
                }

                .print-only-header {
                    display: flex !important;
                    justify-content: space-between;
                    align-items: flex-end;
                    border-bottom: 3px solid #111111;
                    padding-bottom: 0.75rem;
                    margin-bottom: 1.25rem;
                }

                .print-only-header h2 {
                    margin: 0;
                    font-size: 16pt;
                    letter-spacing: -0.02em;
                }

                .print-only-header p {
                    margin: 0.2rem 0 0;
                    font-size: 9pt;
                    color: #55544F;
                }

                .reporte-kpis {
                    display: grid !important;
                    grid-template-columns: repeat(3, 1fr) !important;
                    gap: 0.75rem !important;
                    margin-bottom: 1.5rem !important;
                    break-inside: avoid;
                }

                .reporte-kpis article {
                    border: 1.5px solid #111111 !important;
                    padding: 0.85rem !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                table {
                    width: 100% !important;
                    border-collapse: collapse !important;
                    overflow: visible !important;
                    font-size: 9.5pt !important;
                    margin-bottom: 1.25rem !important;
                }

                th, td {
                    border: 1px solid #111111 !important;
                    padding: 0.45rem 0.6rem !important;
                    white-space: normal !important;
                }

                tr, h4 {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
            }
        </style>

        <div class="print-only-header">
            <div>
                <h2>ELIEL'S BARBER SHOP — CORTE DE CAJA</h2>
                <p>Periodo consultado: <strong>{{ \Carbon\Carbon::parse($reporte_inicio)->format('d/m/Y') }}</strong> al <strong>{{ \Carbon\Carbon::parse($reporte_fin)->format('d/m/Y') }}</strong></p>
            </div>
            <div style="text-align: right;">
                <p>Generado: {{ now()->format('d/m/Y h:i A') }}</p>
                <p>Responsable: {{ auth()->user()->name }}</p>
            </div>
        </div>

        <div class="no-print" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <h3 style="margin: 0;">Registro y Reporte de Ventas</h3>
            <button type="button" onclick="window.print()" class="eb-cta-lime">IMPRIMIR / GUARDAR PDF ↗</button>
        </div>

        <fieldset style="background: var(--white); margin-bottom: 1.5rem;">
            <legend>Filtrar periodo del reporte</legend>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
                <div>
                    <label><strong>Desde:</strong></label><br>
                    <input type="date" wire:model.live="reporte_inicio">
                </div>
                <div>
                    <label><strong>Hasta:</strong></label><br>
                    <input type="date" wire:model.live="reporte_fin">
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="button" wire:click="filtrarHoy">Solo Hoy</button>
                    <button type="button" wire:click="filtrarMes">Todo este Mes</button>
                </div>
            </div>
        </fieldset>

        <div class="reporte-kpis" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
            <article style="margin: 0; background: var(--white);">
                <small style="text-transform: uppercase; font-weight: 700; color: var(--ink-muted);">Servicios Completados ({{ $cortesRealizados->count() }})</small>
                <h3 style="font-size: 1.75rem; margin-top: 0.35rem;">${{ number_format($totalCortes, 2) }} MXN</h3>
            </article>

            <article style="margin: 0; background: var(--white);">
                <small style="text-transform: uppercase; font-weight: 700; color: var(--ink-muted);">Productos Entregados ({{ $ventasProductos->count() }})</small>
                <h3 style="font-size: 1.75rem; margin-top: 0.35rem;">${{ number_format($totalProductos, 2) }} MXN</h3>
            </article>

            <article style="margin: 0; background: var(--ink-black); color: var(--white);">
                <small style="text-transform: uppercase; font-weight: 700; color: var(--lime);">Ingreso Total del Periodo</small>
                <h3 style="font-size: 1.75rem; margin-top: 0.35rem; color: var(--lime);">${{ number_format($granTotal, 2) }} MXN</h3>
            </article>
        </div>

        <h4>1. Cortes y Servicios Realizados (Estado: Completada)</h4>
        @if ($cortesRealizados->count() > 0)
            <table style="margin-bottom: 2rem;">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Barbero</th>
                        <th>Servicio</th>
                        <th>Importe</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cortesRealizados as $corte)
                        <tr>
                            <td>{{ $corte->fecha }}</td>
                            <td>{{ \Carbon\Carbon::parse($corte->hora)->format('h:i A') }}</td>
                            <td>{{ $corte->cliente_nombre }}</td>
                            <td>{{ $corte->barbero->nombre ?? 'N/A' }}</td>
                            <td>{{ $corte->servicio->nombre ?? 'N/A' }}</td>
                            <td><strong>${{ number_format($corte->servicio->precio ?? 0, 2) }} MXN</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="margin-bottom: 2rem;">No hay cortes marcados como <strong>Completada</strong> en estas fechas.</p>
        @endif

        <h4>2. Productos Vendidos en Sucursal (Estado: Entregado)</h4>
        @if ($ventasProductos->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Fecha de Registro</th>
                        <th>Cliente</th>
                        <th>Detalle de Productos</th>
                        <th>Total Cobrado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ventasProductos as $venta)
                        <tr>
                            <td>{{ $venta->created_at->format('d/m/Y h:i A') }}</td>
                            <td>{{ $venta->cliente_nombre }}</td>
                            <td>{{ $venta->detalle_productos }}</td>
                            <td><strong>${{ number_format($venta->total, 2) }} MXN</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No hay pedidos de productos marcados como <strong>Entregado</strong> en estas fechas.</p>
        @endif
    @endif

    {{-- PESTAÑA 2: BARBEROS --}}
    @if ($pestana === 'barberos')
        <h3>Agregar Nuevo Barbero</h3>
        <form wire:submit="agregarBarbero" style="margin-bottom: 2rem;">
            <fieldset>
                <legend>Datos del personal</legend>
                <p>
                    <label>Nombre:</label><br>
                    <input type="text" wire:model="barbero_nombre" placeholder="Ej. Mateo">
                </p>
                <p>
                    <label>Puesto:</label><br>
                    <input type="text" wire:model="barbero_puesto" placeholder="Ej. Barbero Senior">
                </p>
                <p>
                    <label>Especialidad:</label><br>
                    <input type="text" wire:model="barbero_especialidad" placeholder="Ej. Fades y diseño con navaja">
                </p>
                <p>
                    <label>Horario de atención:</label><br>
                    <input type="text" wire:model="barbero_horario" placeholder="Ej. Lunes a Viernes, 10:00 AM - 7:00 PM">
                </p>
            </fieldset>
            <button type="submit">Guardar Barbero</button>
        </form>

        <h3>Equipo Actual</h3>
        @foreach ($this->barberos as $barbero)
            <article>
                <h4>{{ $barbero->nombre }} ({{ $barbero->puesto }})</h4>
                <p>{{ $barbero->especialidad }} — <em>{{ $barbero->horario }}</em></p>
                @if ($barbero->foto)
                    <p><img src="{{ asset('storage/' . $barbero->foto) }}" alt="{{ $barbero->nombre }}" style="max-width: 130px; border: 2px solid #000;"></p>
                @endif

                <form method="POST" action="{{ route('admin.barberos.foto', $barbero) }}" enctype="multipart/form-data" style="margin: 0.75rem 0; display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                    @csrf
                    <input type="file" name="imagen" accept="image/*" required>
                    <button type="submit">Guardar Foto</button>
                </form>

                <p>Estado: <strong>{{ $barbero->activo ? 'Activo' : 'Inactivo' }}</strong></p>
                <button type="button" wire:click="toggleBarbero({{ $barbero->id }})">
                    {{ $barbero->activo ? 'Desactivar' : 'Activar' }}
                </button>
                <button type="button" wire:click="eliminarBarbero({{ $barbero->id }})">Eliminar</button>
            </article>
        @endforeach
    @endif

    {{-- PESTAÑA 3: SERVICIOS --}}
    @if ($pestana === 'servicios')
        <h3>Agregar Nuevo Servicio</h3>
        <form wire:submit="agregarServicio" style="margin-bottom: 2rem;">
            <fieldset>
                <legend>Detalles del corte o tratamiento</legend>
                <p>
                    <label>Nombre del servicio:</label><br>
                    <input type="text" wire:model="servicio_nombre" placeholder="Ej. Corte + Mascarilla Negra">
                </p>
                <p>
                    <label>Descripción:</label><br>
                    <input type="text" wire:model="servicio_descripcion" placeholder="Descripción breve del servicio">
                </p>
                <p>
                    <label>Precio ($ MXN):</label><br>
                    <input type="number" step="0.01" wire:model="servicio_precio" placeholder="200">
                </p>
                <p>
                    <label>Duración (minutos):</label><br>
                    <input type="number" wire:model="servicio_duracion">
                </p>
            </fieldset>
            <button type="submit">Agregar Servicio</button>
        </form>

        <h3>Catálogo Actual</h3>
        @foreach ($this->servicios as $servicio)
            <article>
                <h4>{{ $servicio->nombre }} — ${{ number_format($servicio->precio, 2) }} MXN ({{ $servicio->duracion_minutos }} min)</h4>
                <p>{{ $servicio->descripcion }}</p>
                @if ($servicio->imagen)
                    <p><img src="{{ asset('storage/' . $servicio->imagen) }}" alt="{{ $servicio->nombre }}" style="max-width: 140px; border: 2px solid #000;"></p>
                @endif

                <form method="POST" action="{{ route('admin.servicios.foto', $servicio) }}" enctype="multipart/form-data" style="margin: 0.75rem 0; display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                    @csrf
                    <input type="file" name="imagen" accept="image/*" required>
                    <button type="submit">Guardar Foto</button>
                </form>

                <p>Estado: <strong>{{ $servicio->activo ? 'Visible' : 'Oculto' }}</strong></p>
                <button type="button" wire:click="toggleServicio({{ $servicio->id }})">
                    {{ $servicio->activo ? 'Ocultar' : 'Mostrar' }}
                </button>
                <button type="button" wire:click="eliminarServicio({{ $servicio->id }})">Eliminar</button>
            </article>
        @endforeach
    @endif

    {{-- PESTAÑA 4: PRODUCTOS --}}
    @if ($pestana === 'productos')
        <h3>Subir Nuevo Producto</h3>
        <form wire:submit="agregarProducto" style="margin-bottom: 2rem;">
            <fieldset>
                <legend>Datos del producto</legend>
                <p>
                    <label>Nombre del producto:</label><br>
                    <input type="text" wire:model="producto_nombre" placeholder="Ej. Polvo Texturizador">
                </p>
                <p>
                    <label>Precio ($ MXN):</label><br>
                    <input type="number" step="0.01" wire:model="producto_precio" placeholder="190">
                </p>
                <p>
                    <label>Stock inicial (unidades en tienda):</label><br>
                    <input type="number" min="0" wire:model="producto_stock" placeholder="10">
                </p>
                <p>
                    <label>
                        <input type="checkbox" wire:model="producto_disponible"> Disponible en tienda
                    </label>
                </p>
            </fieldset>
            <button type="submit">Publicar Producto</button>
        </form>

        <h3>Inventario Actual</h3>
        @foreach ($this->productos as $producto)
            <article>
                <h4>{{ $producto->nombre }} — ${{ number_format($producto->precio, 2) }} MXN</h4>
                @if ($producto->imagen)
                    <p><img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" style="max-width: 120px; border: 2px solid #000;"></p>
                @endif

                <div style="margin: 0.75rem 0; padding: 0.85rem; background: var(--white); border: var(--border-hard); display: flex; gap: 0.65rem; flex-wrap: wrap; align-items: center;">
                    <strong>Existencias: {{ $producto->stock }} unidades</strong>
                    <button type="button" wire:click="ajustarStock({{ $producto->id }}, -1)" style="padding: 0.4rem 0.75rem;">-1</button>
                    <button type="button" wire:click="ajustarStock({{ $producto->id }}, 1)" style="padding: 0.4rem 0.75rem; background: var(--lime); color: var(--ink-black);">+1</button>
                    <button type="button" wire:click="ajustarStock({{ $producto->id }}, 5)" style="padding: 0.4rem 0.75rem; background: var(--lime); color: var(--ink-black);">+5</button>
                    <label style="margin-left: 0.5rem; font-size: 0.75rem;">
                        Fijar exacto:
                        <input type="number" min="0" value="{{ $producto->stock }}" wire:change="actualizarStockDirecto({{ $producto->id }}, $event.target.value)" style="width: 85px; padding: 0.35rem 0.5rem; margin-top: 0;">
                    </label>
                </div>

                <form method="POST" action="{{ route('admin.productos.foto', $producto) }}" enctype="multipart/form-data" style="margin: 0.75rem 0; display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center;">
                    @csrf
                    <input type="file" name="imagen" accept="image/*" required>
                    <button type="submit">Guardar Foto</button>
                </form>

                <p>Estado: <strong>{{ ($producto->disponible && $producto->stock > 0) ? 'Disponible (' . $producto->stock . ' pzs)' : 'Agotado' }}</strong></p>
                <button type="button" wire:click="toggleProducto({{ $producto->id }})">
                    Cambiar disponibilidad
                </button>
                <button type="button" wire:click="eliminarProducto({{ $producto->id }})">Eliminar</button>
            </article>
        @endforeach
    @endif

    {{-- PESTAÑA 5: EVIDENCIAS / GALERÍA DE CORTES --}}
    @if ($pestana === 'evidencias')
        <h3>Subir Evidencia de Corte</h3>
        <form method="POST" action="{{ route('admin.evidencias') }}" enctype="multipart/form-data" style="margin-bottom: 2rem;">
            @csrf
            <fieldset>
                <legend>Nueva fotografía para el portafolio público</legend>
                <p>
                    <label>Título o estilo del corte:</label><br>
                    <input type="text" name="evidencia_titulo" required placeholder="Ej. Mid Fade con diseño de navaja">
                    @error('evidencia_titulo') <br><strong>{{ $message }}</strong> @enderror
                </p>
                <p>
                    <label>Descripción o barbero que lo realizó (opcional):</label><br>
                    <input type="text" name="evidencia_descripcion" placeholder="Ej. Trabajo realizado por Eliel">
                </p>
                <p>
                    <label>Fotografía del resultado:</label><br>
                    <input type="file" name="evidencia_imagen" accept="image/*" required>
                    @error('evidencia_imagen') <br><strong>{{ $message }}</strong> @enderror
                </p>
            </fieldset>
            <button type="submit">Publicar Evidencia</button>
        </form>

        <h3>Galería Publicada ({{ $this->evidencias->count() }})</h3>
        @forelse ($this->evidencias as $evidencia)
            <article>
                <h4>{{ $evidencia->titulo }}</h4>
                @if ($evidencia->descripcion)
                    <p>{{ $evidencia->descripcion }}</p>
                @endif
                <p>
                    <img src="{{ asset('storage/' . $evidencia->imagen) }}" alt="{{ $evidencia->titulo }}" style="max-width: 240px; border: 3px solid #000;">
                </p>
                <button type="button" wire:click="eliminarEvidencia({{ $evidencia->id }})">Eliminar foto</button>
            </article>
        @empty
            <p>Aún no has subido fotografías de cortes.</p>
        @endforelse
    @endif

    {{-- PESTAÑA 6: HORARIOS, UBICACIÓN Y REDES SOCIALES --}}
    @if ($pestana === 'horarios')
        <h3>Editar Horarios, Ubicación y Redes Sociales</h3>
        @if ($errors->any())
            <aside role="alert" style="margin-bottom: 1rem;">
                <strong>{{ $errors->first() }}</strong>
            </aside>
        @endif

        <form wire:submit="guardarHorarios">
            <fieldset>
                <legend>Horarios y Ubicación en Inicio</legend>
                <p>
                    <label>Horario entre semana:</label><br>
                    <input type="text" wire:model="horario_semana" style="width: 100%; max-width: 480px;">
                </p>
                <p>
                    <label>Horario de domingo:</label><br>
                    <input type="text" wire:model="horario_domingo" style="width: 100%; max-width: 480px;">
                </p>
                <p>
                    <label>Dirección física de la sucursal:</label><br>
                    <input type="text" wire:model="direccion_sucursal" placeholder="Ej. Calle 26 x 27 y 29, Centro, Motul" style="width: 100%; max-width: 480px;">
                </p>
                <p>
                    <label>Enlace de Google Maps (opcional):</label><br>
                    <input type="url" wire:model="mapa_url" placeholder="https://maps.google.com/..." style="width: 100%; max-width: 480px;">
                </p>
            </fieldset>

            <fieldset>
                <legend>Enlaces Oficiales de Redes Sociales (Pie de Página)</legend>
                <p>
                    <label>Enlace de Facebook:</label><br>
                    <input type="url" wire:model="red_facebook" placeholder="https://www.facebook.com/tu-barberia" style="width: 100%; max-width: 480px;">
                </p>
                <p>
                    <label>Enlace de Instagram:</label><br>
                    <input type="url" wire:model="red_instagram" placeholder="https://www.instagram.com/tu-barberia" style="width: 100%; max-width: 480px;">
                </p>
                <p>
                    <label>Enlace de TikTok (opcional):</label><br>
                    <input type="url" wire:model="red_tiktok" placeholder="https://www.tiktok.com/@tu-barberia" style="width: 100%; max-width: 480px;">
                </p>
            </fieldset>

            <button type="submit">Guardar Configuración</button>
        </form>
    @endif

    {{-- PESTAÑA 7: SEGURIDAD Y CREDENCIALES DEL ADMINISTRADOR --}}
    @if ($pestana === 'seguridad')
        <h3>Seguridad de la Cuenta Administradora</h3>
        <p style="margin-bottom: 1.25rem; color: var(--ink-muted);">
            Actualiza el correo electrónico de acceso y establece una contraseña segura de al menos 8 caracteres para reemplazar la cuenta base de prueba.
        </p>

        @if ($errors->any())
            <aside role="alert" style="margin-bottom: 1.25rem; background: var(--coral); color: var(--white);">
                <strong>{{ $errors->first() }}</strong>
            </aside>
        @endif

        <form method="POST" action="{{ route('admin.seguridad') }}">
            @csrf
            <fieldset>
                <legend>Credenciales Privadas del Administrador</legend>
                <p>
                    <label for="admin_name">Nombre del Administrador:</label><br>
                    <input type="text" id="admin_name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
                </p>
                <p>
                    <label for="admin_email">Nuevo Correo Electrónico de Acceso:</label><br>
                    <input type="email" id="admin_email" name="email" value="{{ old('email', auth()->user()->email) }}" required>
                </p>
                <p>
                    <label for="password_actual">Contraseña Actual (obligatoria para confirmar):</label><br>
                    <div style="display: flex; gap: 0.5rem; align-items: center; max-width: 520px; margin-top: 0.35rem;">
                        <input type="password" id="password_actual" name="password_actual" required placeholder="Ingresa tu contraseña actual" style="margin-top: 0; flex: 1;">
                        <button type="button" onclick="(function(b){var i=document.getElementById('password_actual');if(!i)return;var m=i.type==='password';i.type=m?'text':'password';b.textContent=m?'Ocultar':'Mostrar';})(this)" style="margin-top: 0; padding: 0.7rem 0.9rem; white-space: nowrap;">Mostrar</button>
                    </div>
                </p>
                <p>
                    <label for="password_nueva">Nueva Contraseña (opcional, mínimo 8 caracteres):</label><br>
                    <div style="display: flex; gap: 0.5rem; align-items: center; max-width: 520px; margin-top: 0.35rem;">
                        <input type="password" id="password_nueva" name="password_nueva" minlength="8" placeholder="Déjalo en blanco si no deseas cambiarla" style="margin-top: 0; flex: 1;">
                        <button type="button" onclick="(function(b){var i=document.getElementById('password_nueva');if(!i)return;var m=i.type==='password';i.type=m?'text':'password';b.textContent=m?'Ocultar':'Mostrar';})(this)" style="margin-top: 0; padding: 0.7rem 0.9rem; white-space: nowrap;">Mostrar</button>
                    </div>
                </p>
                <p>
                    <label for="password_nueva_confirmation">Confirmar Nueva Contraseña:</label><br>
                    <div style="display: flex; gap: 0.5rem; align-items: center; max-width: 520px; margin-top: 0.35rem;">
                        <input type="password" id="password_nueva_confirmation" name="password_nueva_confirmation" minlength="8" placeholder="Repite la nueva contraseña" style="margin-top: 0; flex: 1;">
                        <button type="button" onclick="(function(b){var i=document.getElementById('password_nueva_confirmation');if(!i)return;var m=i.type==='password';i.type=m?'text':'password';b.textContent=m?'Ocultar':'Mostrar';})(this)" style="margin-top: 0; padding: 0.7rem 0.9rem; white-space: nowrap;">Mostrar</button>
                    </div>
                </p>
            </fieldset>
            <button type="submit" class="eb-cta-lime">ACTUALIZAR CREDENCIALES SEGURAS ✓</button>
        </form>
    @endif
</div>
