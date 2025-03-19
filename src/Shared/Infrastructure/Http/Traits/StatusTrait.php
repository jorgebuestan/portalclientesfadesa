<?php

namespace Src\Shared\Infrastructure\Http\Traits;

trait StatusTrait
{
    public function scopeStatus($query, $status = 'activo')
    {
        $query->where('status', $status);
    }
}
