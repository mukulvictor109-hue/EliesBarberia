<?php

namespace Database\Seeders;

use App\Models\Barbero;
use App\Models\Configuracion;
use App\Models\Producto;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador para el panel
        User::create([
            'name' => 'Eliel Admin',
            'email' => 'admin@elielsbarber.com',
            'password' => Hash::make('admin123'),
        ]);

        // Barberos iniciales
        Barbero::create([
            'nombre' => 'Eliel',
            'puesto' => 'Barbero Principal',
            'especialidad' => 'Cortes urbanos, fades y diseño de barba.',
            'horario' => 'Lunes a sábado, 10:00 AM - 8:00 PM',
            'activo' => true,
        ]);

        Barbero::create([
            'nombre' => 'Carlos',
            'puesto' => 'Barbero Estilista',
            'especialidad' => 'Corte clásico a tijera y perfilado.',
            'horario' => 'Martes a domingo, 11:00 AM - 7:00 PM',
            'activo' => true,
        ]);

        // Servicios iniciales
        Servicio::create([
            'nombre' => 'Corte Clásico',
            'descripcion' => 'Corte tradicional a tijera o máquina con terminado limpio.',
            'precio' => 150.00,
            'duracion_minutos' => 30,
            'activo' => true,
        ]);

        Servicio::create([
            'nombre' => 'Fade / Desvanecido',
            'descripcion' => 'Degradado de precisión (low, mid o high fade) con navaja.',
            'precio' => 180.00,
            'duracion_minutos' => 45,
            'activo' => true,
        ]);

        Servicio::create([
            'nombre' => 'Alineación y Ritual de Barba',
            'descripcion' => 'Perfilado con toalla caliente, vapor y aceites esenciales.',
            'precio' => 100.00,
            'duracion_minutos' => 20,
            'activo' => true,
        ]);

        Servicio::create([
            'nombre' => "Paquete Eliel's (Corte + Barba)",
            'descripcion' => 'Servicio completo de imagen personal.',
            'precio' => 250.00,
            'duracion_minutos' => 60,
            'activo' => true,
        ]);

        // Productos iniciales
        Producto::create([
            'nombre' => 'Cera Mate Moldeadora',
            'precio' => 180.00,
            'disponible' => true,
        ]);

        Producto::create([
            'nombre' => 'Gel Fijador Extra Fuerte',
            'precio' => 120.00,
            'disponible' => true,
        ]);

        Producto::create([
            'nombre' => 'Aceite Hidratante para Barba',
            'precio' => 210.00,
            'disponible' => false,
        ]);

        // Horarios configurables de sucursal
        Configuracion::create([
            'clave' => 'horario_semana',
            'valor' => 'Lunes a Sábado: 10:00 AM - 8:00 PM',
        ]);

        Configuracion::create([
            'clave' => 'horario_domingo',
            'valor' => 'Domingos: 11:00 AM - 5:00 PM',
        ]);
    }
}
