<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barbero extends Model
{
    protected $fillable = [
        'nombre',
        'puesto',
        'especialidad',
        'horario',
        'foto',
        'activo',
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}
