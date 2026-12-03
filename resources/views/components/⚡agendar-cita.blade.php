<?php

use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Servicio;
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
        $this->validate([
            'barbero' => 'required|exists:barberos,id',
            'servicio' => 'required|exists:servicios,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required',
            'cliente_nombre' => 'required|string|min:3|max:100',
            'cliente_telefono' => 'required|string|min:8|max:20',
        ], [
            'barbero.required' => 'Selecciona un barbero.',
            'servicio.required' => 'Selecciona un servicio.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
            'hora.required' => 'Elige un horario disponible.',
            'cliente_nombre.required' => 'Escribe tu nombre completo.',
            'cliente_telefono.required' => 'Ingresa un número de teléfono o WhatsApp.',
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

        Cita::create([
            'cliente_nombre' => $this->cliente_nombre,
            'cliente_telefono' => $this->cliente_telefono,
            'barbero_id' => $this->barbero,
            'servicio_id' => $this->servicio,
            'fecha' => $this->fecha,
            'hora' => $this->hora,
            'estado' => 'pendiente',
        ]);

        $this->citaConfirmada = true;
        $this->reset(['hora', 'cliente_nombre', 'cliente_telefono']);
    }
};
?>

<div>
    @if ($citaConfirmada)
        <aside role="alert">
            <h3>¡Cita registrada con éxito!</h3>
            <p>Tu lugar ha quedado apartado. Te esperamos puntual en la sucursal.</p>
            <p>
                <button type="button" wire:click="$set('citaConfirmada', false)">Agendar otra cita</button>
            </p>
        </aside>
    @endif

    <form wire:submit="agendar">
        <fieldset>
            <legend>1. Elige tu servicio y barbero</legend>

            <p>
                <label for="servicio">Servicio:</label><br>
                <select id="servicio" wire:model.live="servicio">
                    <option value="">-- Selecciona un corte o servicio --</option>
                    @foreach ($this->servicios as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nombre }} (${{ number_format($item->precio, 2) }} - {{ $item->duracion_minutos }} min)
                        </option>
                    @endforeach
                </select>
                @error('servicio') <br><strong>{{ $message }}</strong> @enderror
            </p>

            <p>
                <label for="barbero">Barbero:</label><br>
                <select id="barbero" wire:model.live="barbero">
                    <option value="">-- Selecciona tu barbero --</option>
                    @foreach ($this->barberos as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nombre }} ({{ $item->puesto }})
                        </option>
                    @endforeach
                </select>
                @error('barbero') <br><strong>{{ $message }}</strong> @enderror
            </p>
        </fieldset>

        <fieldset>
            <legend>2. Fecha y horario disponible</legend>

            <p>
                <label for="fecha">Fecha:</label><br>
                <input type="date" id="fecha" wire:model.live="fecha" min="{{ date('Y-m-d') }}">
                @error('fecha') <br><strong>{{ $message }}</strong> @enderror
            </p>

            <p>
                <label for="hora">Horario disponible:</label><br>
                <select id="hora" wire:model="hora">
                    <option value="">-- Elige una hora --</option>
                    @forelse ($this->horasDisponibles as $valor => $etiqueta)
                        <option value="{{ $valor }}">{{ $etiqueta }}</option>
                    @empty
                        <option value="" disabled>Sin horarios disponibles para este día</option>
                    @endforelse
                </select>
                @error('hora') <br><strong>{{ $message }}</strong> @enderror
            </p>
        </fieldset>

        <fieldset>
            <legend>3. Tus datos de contacto</legend>

            <p>
                <label for="cliente_nombre">Nombre completo:</label><br>
                <input type="text" id="cliente_nombre" wire:model="cliente_nombre" placeholder="Ej. Juan Pérez">
                @error('cliente_nombre') <br><strong>{{ $message }}</strong> @enderror
            </p>

            <p>
                <label for="cliente_telefono">Teléfono / WhatsApp:</label><br>
                <input type="tel" id="cliente_telefono" wire:model="cliente_telefono" placeholder="Ej. 9911234567">
                @error('cliente_telefono') <br><strong>{{ $message }}</strong> @enderror
            </p>
        </fieldset>

        <p>
            <button type="submit" wire:loading.attr="disabled">
                <span wire:loading.remove>Confirmar mi cita</span>
                <span wire:loading>Guardando cita...</span>
            </button>
        </p>
    </form>
</div>
