<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $fillable = [
        'cliente_nombre',
        'cliente_telefono',
        'barbero_id',
        'servicio_id',
        'fecha',
        'hora',
        'estado',
    ];

    public function barbero()
    {
        return $this->belongsTo(Barbero::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }
}
