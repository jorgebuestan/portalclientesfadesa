<?php

namespace Src\Transportist\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;

class Transportist extends Model
{
    protected $fillable = [
        'cedula', 'nombre', 'celular', 'vehiculo',
        'placa_vehiculo', 'transporte', 'destino',
        'observaciones', 'foto'
    ];
}