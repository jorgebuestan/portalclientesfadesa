<?php

namespace Src\Transportist\Domain\Entities;

class TransportistEntity
{
    public function __construct(
        public string $codigo,
        public string $cedula,
        public string $nombre,
        public string $celular,
        public string $vehiculo,
        public string $placa_vehiculo,
        public string $transporte,
        public string $destino,
        public ?string $observaciones,
        public ?string $foto,
    ) {}
}