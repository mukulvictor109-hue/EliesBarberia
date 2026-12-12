<?php

use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Configuracion;
use App\Models\Evidencia;
use App\Models\Producto;
use App\Models\Servicio;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $pestana = 'citas';
    public $mensaje = '';

    // Campos de Horarios y Ubicación
    public $horario_semana = '';
    public $horario_domingo = '';
    public $direccion_sucursal = '';
    public $mapa_url = '';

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
    public $producto_disponible = true;
    public $producto_imagen;

    public function mount()
    {
        if (session('mensaje_exito') || (session('errors') && session('errors')->hasAny(['evidencia_titulo', 'evidencia_imagen']))) {
            $this->pestana = 'evidencias';
        }

        $this->horario_semana = Configuracion::where('clave', 'horario_semana')->value('valor') ?? '';
        $this->horario_domingo = Configuracion::where('clave', 'horario_domingo')->value('valor') ?? '';
        $this->direccion_sucursal = Configuracion::where('clave', 'direccion_sucursal')->value('valor') ?? 'Calle Principal #123, Centro';
        $this->mapa_url = Configuracion::where('clave', 'mapa_url')->value('valor') ?? '';
    }

    public function cambiarPestana($nombre)
    {
        $this->pestana = $nombre;
        $this->mensaje = '';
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
        $this->mensaje = 'Barbero agregado correctamente.';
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
        $this->mensaje = 'Servicio agregado al catálogo.';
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
            'producto_imagen' => 'nullable|image|max:2048',
        ]);

        $rutaImagen = null;
        if ($this->producto_imagen) {
            $rutaImagen = $this->producto_imagen->store('productos', 'public');
        }

        Producto::create([
            'nombre' => $this->producto_nombre,
            'precio' => $this->producto_precio,
            'disponible' => (bool) $this->producto_disponible,
            'imagen' => $rutaImagen,
        ]);

        $this->reset(['producto_nombre', 'producto_precio', 'producto_imagen']);
        $this->producto_disponible = true;
        $this->mensaje = 'Producto publicado en la tienda.';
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

    // --- HORARIOS Y UBICACIÓN ---
    public function guardarHorarios()
    {
        $this->validate([
            'horario_semana' => 'required|string|max:200',
            'horario_domingo' => 'required|string|max:200',
            'direccion_sucursal' => 'required|string|max:255',
            'mapa_url' => 'nullable|string|max:500',
        ]);

        Configuracion::updateOrCreate(['clave' => 'horario_semana'], ['valor' => $this->horario_semana]);
        Configuracion::updateOrCreate(['clave' => 'horario_domingo'], ['valor' => $this->horario_domingo]);
        Configuracion::updateOrCreate(['clave' => 'direccion_sucursal'], ['valor' => $this->direccion_sucursal]);
        Configuracion::updateOrCreate(['clave' => 'mapa_url'], ['valor' => $this->mapa_url]);

        $this->mensaje = 'Horarios y ubicación actualizados en la página principal.';
    }
};
?>

<div>
    <nav style="margin-bottom: 1.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <button type="button" wire:click="cambiarPestana('citas')">Citas ({{ $this->citas->count() }})</button>
        <button type="button" wire:click="cambiarPestana('barberos')">Barberos</button>
        <button type="button" wire:click="cambiarPestana('servicios')">Servicios</button>
        <button type="button" wire:click="cambiarPestana('productos')">Productos</button>
        <button type="button" wire:click="cambiarPestana('evidencias')">Evidencias / Cortes</button>
        <button type="button" wire:click="cambiarPestana('horarios')">Horarios y Ubicación</button>
    </nav>

    @if ($mensaje)
        <aside role="alert" style="margin-bottom: 1.5rem;">
            <strong>{{ $mensaje }}</strong>
        </aside>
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
                    <label>Foto del producto (opcional):</label><br>
                    <input type="file" wire:model="producto_imagen" accept="image/*">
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
                <p>Estado: <strong>{{ $producto->disponible ? 'Disponible' : 'Agotado' }}</strong></p>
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
        @if (session('mensaje_exito'))
            <aside role="alert" style="margin-bottom: 1rem;">
                <strong>{{ session('mensaje_exito') }}</strong>
            </aside>
        @endif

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

    {{-- PESTAÑA 6: HORARIOS Y UBICACIÓN --}}
    @if ($pestana === 'horarios')
        <h3>Editar Horarios y Ubicación de la Barbería</h3>
        <form wire:submit="guardarHorarios">
            <fieldset>
                <legend>Información visible en la página de Inicio</legend>
                <p>
                    <label>Horario entre semana:</label><br>
                    <input type="text" wire:model="horario_semana" style="width: 100%; max-width: 450px;">
                </p>
                <p>
                    <label>Horario de domingo:</label><br>
                    <input type="text" wire:model="horario_domingo" style="width: 100%; max-width: 450px;">
                </p>
                <p>
                    <label>Dirección física de la sucursal:</label><br>
                    <input type="text" wire:model="direccion_sucursal" placeholder="Ej. Calle 26 x 27 y 29, Centro, Motul" style="width: 100%; max-width: 450px;">
                </p>
                <p>
                    <label>Enlace de Google Maps (opcional):</label><br>
                    <input type="url" wire:model="mapa_url" placeholder="https://maps.google.com/..." style="width: 100%; max-width: 450px;">
                </p>
            </fieldset>
            <button type="submit">Guardar Horarios y Ubicación</button>
        </form>
    @endif
</div>
