<?php

namespace Src\Transportist\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Src\Transportist\Infrastructure\Database\Factories\TransportistFactory;

class Transportist extends Model
{
    use HasFactory;

    protected static function newFactory()
    {
        return TransportistFactory::new();
    }

    protected $fillable = [
        'codigo','cedula', 'nombre', 'celular', 'vehiculo',
        'placa_vehiculo', 'transporte', 'destino',
        'observaciones', 'foto'
    ];

    
}