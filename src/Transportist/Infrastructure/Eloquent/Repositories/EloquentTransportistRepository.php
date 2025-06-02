<?php

namespace Src\Transportist\Infrastructure\Eloquent\Repositories;

use Src\Transportist\Domain\Contracts\Repositories\TransportistRepository;
use Src\Transportist\Domain\Entities\TransportistEntity;
use Src\Transportist\Infrastructure\Eloquent\Models\Transportist;

class EloquentTransportistRepository implements TransportistRepository
{
    public function save(array $data): TransportistEntity
    {
        $model = Transportist::create($data);

        return new TransportistEntity(...$model->only([
            'codigo','cedula', 'nombre', 'celular', 'vehiculo',
            'placa_vehiculo', 'transporte', 'destino',
            'observaciones', 'foto'
        ]));
    }
}

