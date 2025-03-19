<?php

namespace Src\Shared\Infrastructure\Http\Traits;

use DateTimeInterface;

trait SerializeDateTrait
{
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}
