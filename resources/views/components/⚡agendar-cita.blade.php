<?php

use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Servicio;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

new class extends Component
{
    #[Url]
    public $barbero = '';

    #[Url]
    public $servicio = '';

    public $fecha = '';
    public $hora = '';
    public $cliente_nombre = '';
    public $cliente_telefono = '';
    public $citaConfirmada = false;

    public function mount()
    {
        $this->fecha = now()->format('Y-m-d');
        if (Auth::check()) {
            $this->cliente_nombre = Auth::user()->name;
            $this->cliente_telefono = Auth::user()->telefono ?? '';
        }
    }

    public function updatedBarbero()
    {
        $this->hora = '';
    }

    public function updatedFecha()
    {
        $this->hora = '';
    }

    #[Computed]
    public function citasActivasUsuario()
    {
        if (!Auth::check()) {
            return 0;
        }

        return Cita::where('user_id', Auth::id())
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->count();
    }

    #[Computed]
    public function barberos()
    {
        return Barbero::where('activo', true)->get();
    }

    #[Computed]
    public function servicios()
    {
        return Servicio::where('activo', true)->get();
    }

    #[Computed]
    public function horasDisponibles()
    {
        $horariosBase = [
            '10:00:00' => '10:00 AM',
            '11:00:00' => '11:00 AM',
            '12:00:00' => '12:00 PM',
            '13:00:00' => '01:00 PM',
            '14:00:00' => '02:00 PM',
            '15:00:00' => '03:00 PM',
            '16:00:00' => '04:00 PM',
            '17:00:00' => '05:00 PM',
            '18:00:00' => '06:00 PM',
            '19:00:00' => '07:00 PM',
        ];

        if (!$this->barbero || !$this->fecha) {
            return $horariosBase;
        }

        $ocupadas = Cita::where('barbero_id', $this->barbero)
            ->where('fecha', $this->fecha)
            ->where('estado', '!=', 'cancelada')
            ->pluck('hora')
            ->toArray();

        return array_diff_key($horariosBase, array_flip($ocupadas));
    }

    public function agendar()
    {
        if ($this->citasActivasUsuario >= 3) {
            $this->addError('limite', 'Has alcanzado el límite máximo de 3 citas activas simultáneas. Espera a que se complete alguno de tus servicios actuales para agendar otro.');
            return;
        }

        $this->validate([
            'barbero' => 'required|exists:barberos,id',
            'servicio' => 'required|exists:servicios,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required',
            'cliente_nombre' => 'required|string|min:3|max:100',
            'cliente_telefono' => 'required|digits:10',
        ], [
            'barbero.required' => 'Selecciona un barbero.',
            'servicio.required' => 'Selecciona un servicio.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required' => 'Elige un horario disponible.',
            'cliente_nombre.required' => 'Escribe tu nombre completo.',
            'cliente_telefono.required' => 'Ingresa un número de teléfono o WhatsApp.',
            'cliente_telefono.digits' => 'El teléfono debe tener exactamente 10 dígitos numéricos.',
        ]);

        $existe = Cita::where('barbero_id', $this->barbero)
            ->where('fecha', $this->fecha)
            ->where('hora', $this->hora)
            ->where('estado', '!=', 'cancelada')
            ->exists();

        if ($existe) {
            $this->addError('hora', 'Este horario acaba de ser ocupado. Por favor elige otro.');
            $this->hora = '';
            return;
        }

        if (Auth::check() && empty(Auth::user()->telefono)) {
            Auth::user()->update(['telefono' => $this->cliente_telefono]);
        }

        Cita::create([
            'user_id' => Auth::id(),
            'cliente_nombre' => $this->cliente_nombre,
            'cliente_telefono' => $this->cliente_telefono,
            'barbero_id' => $this->barbero,
            'servicio_id' => $this->servicio,
            'fecha' => $this->fecha,
            'hora' => $this->hora,
            'estado' => 'pendiente',
        ]);

        $this->citaConfirmada = true;
        $this->reset(['hora']);
        $this->cliente_nombre = Auth::user()?->name ?? '';
        $this->cliente_telefono = Auth::user()?->telefono ?? $this->cliente_telefono;
    }
};
?>

<div>
    <style>
        .eb-booking-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .eb-booking-card {
            border: var(--border-hard);
            background: var(--white);
            padding: 1.75rem;
            box-shadow: 5px 5px 0 var(--ink-black);
        }

        .eb-step-tag {
            display: inline-block;
            background: var(--ink-black);
            color: var(--lime);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            padding: 0.3rem 0.7rem;
            margin-bottom: 1.1rem;
        }

        .eb-field-group {
            margin-bottom: 1.15rem;
        }

        .eb-field-group input,
        .eb-field-group select {
            max-width: 100%;
        }

        .eb-field-err {
            display: block;
            color: var(--coral);
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        @media (max-width: 820px) {
            .eb-booking-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @if ($citaConfirmada)
        <aside role="alert" style="margin-bottom: 2rem; flex-direction: column; align-items: flex-start;">
            <div>
                <h3 style="margin-bottom: 0.35rem;">¡CITA REGISTRADA CON ÉXITO!</h3>
                <p style="margin: 0; font-weight: 500;">Tu lugar ha quedado apartado. Te esperamos puntual en sucursal.</p>
            </div>
            @if ($this->citasActivasUsuario < 3)
                <button type="button" wire:click="$set('citaConfirmada', false)">Agendar otra cita</button>
            @endif
        </aside>
    @endif

    @if ($this->citasActivasUsuario >= 3)
        <aside role="alert" style="margin-bottom: 2rem; flex-direction: column; align-items: flex-start; background-color: #111111; color: #FFFFFF; border: 2px solid var(--lime);">
            <div>
                <h3 style="color: var(--lime); margin-bottom: 0.35rem;">LÍMITE DE SERVICIOS ACTIVOS ALCANZADO (3/3)</h3>
                <p style="margin: 0 0 0.85rem 0; font-weight: 400; color: #EAE8E1;">
                    Ya cuentas con 3 servicios pendientes o confirmados. Por favor espera a ser atendido en sucursal antes de reservar otro horario.
                </p>
                <a href="{{ route('mi-cuenta') }}" class="eb-cta-lime">VER MIS CITAS EN MI CUENTA ↗</a>
            </div>
        </aside>
    @endif

    @error('limite')
        <aside role="alert" style="margin-bottom: 1.5rem;">
            <strong>{{ $message }}</strong>
        </aside>
    @enderror

    <form wire:submit="agendar">
        <div class="eb-booking-grid">
            {{-- PASO 1 --}}
            <div class="eb-booking-card">
                <span class="eb-step-tag">Paso 01 · El Ritual</span>

                <div class="eb-field-group">
                    <label for="servicio">Servicio o Corte:</label><br>
                    <select id="servicio" wire:model.live="servicio">
                        <option value="">-- Selecciona un corte o servicio --</option>
                        @foreach ($this->servicios as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nombre }} (${{ number_format($item->precio, 0) }} MXN · {{ $item->duracion_minutos }} min)
                            </option>
                        @endforeach
                    </select>
                    @error('servicio') <strong class="eb-field-err">{{ $message }}</strong> @enderror
                </div>

                <div class="eb-field-group" style="margin-bottom: 0;">
                    <label for="barbero">Barbero de preferencia:</label><br>
                    <select id="barbero" wire:model.live="barbero">
                        <option value="">-- Selecciona tu barbero --</option>
                        @foreach ($this->barberos as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nombre }} — {{ $item->puesto }}
                            </option>
                        @endforeach
                    </select>
                    @error('barbero') <strong class="eb-field-err">{{ $message }}</strong> @enderror
                </div>
            </div>

            {{-- PASO 2 --}}
            <div class="eb-booking-card">
                <span class="eb-step-tag">Paso 02 · Fecha y Hora</span>

                <div class="eb-field-group">
                    <label for="fecha">Día de tu cita:</label><br>
                    <input type="date" id="fecha" wire:model.live="fecha" min="{{ date('Y-m-d') }}">
                    @error('fecha') <strong class="eb-field-err">{{ $message }}</strong> @enderror
                </div>

                <div class="eb-field-group" style="margin-bottom: 0;">
                    <label for="hora">Horario disponible:</label><br>
                    <select id="hora" wire:model="hora">
                        <option value="">-- Elige una hora --</option>
                        @forelse ($this->horasDisponibles as $valor => $etiqueta)
                            <option value="{{ $valor }}">{{ $etiqueta }}</option>
                        @empty
                            <option value="" disabled>Sin horarios disponibles para este día</option>
                        @endforelse
                    </select>
                    @error('hora') <strong class="eb-field-err">{{ $message }}</strong> @enderror
                </div>
            </div>
        </div>

        {{-- PASO 3 --}}
        <div class="eb-booking-card" style="background: var(--white);">
            <span class="eb-step-tag">Paso 03 · Tus Datos de Contacto</span>

            <div class="eb-booking-grid" style="margin-bottom: 1.25rem;">
                <div class="eb-field-group" style="margin-bottom: 0;">
                    <label for="cliente_nombre">Nombre completo:</label><br>
                    <input type="text" id="cliente_nombre" wire:model="cliente_nombre" placeholder="Ej. Juan Pérez">
                    @error('cliente_nombre') <strong class="eb-field-err">{{ $message }}</strong> @enderror
                </div>

                <div class="eb-field-group" style="margin-bottom: 0;">
                    <label for="cliente_telefono">Teléfono / WhatsApp (10 dígitos):</label><br>
                    <input type="tel" id="cliente_telefono" wire:model="cliente_telefono" maxlength="10" minlength="10" pattern="[0-9]{10}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="10 dígitos (Ej. 9911234567)">
                    @error('cliente_telefono') <strong class="eb-field-err">{{ $message }}</strong> @enderror
                </div>
            </div>

            <button type="submit" class="eb-cta-lime" wire:loading.attr="disabled" @disabled($this->citasActivasUsuario >= 3) style="padding: 0.9rem 1.75rem; font-size: 0.85rem; {{ $this->citasActivasUsuario >= 3 ? 'opacity: 0.45; cursor: not-allowed;' : '' }}">
                <span wire:loading.remove>CONFIRMAR MI CITA ↗</span>
                <span wire:loading>GUARDANDO CITA...</span>
            </button>
        </div>
    </form>
</div>
