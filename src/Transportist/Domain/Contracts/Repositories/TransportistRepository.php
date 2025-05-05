<?php

namespace Src\Transportist\Domain\Contracts\Repositories;

use Src\Transportist\Domain\Entities\TransportistEntity;

interface TransportistRepository
{
    public function save(array $data): TransportistEntity;
}