<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'user_id',
        'cliente_nombre',
        'cliente_email',
        'cliente_telefono',
        'detalle_productos',
        'total',
        'estado',
    ];
}
