<?php

namespace Src\Shared\Infrastructure\Traits;

use Illuminate\Database\Eloquent\Model;

trait UseLogTrait
{
    public function saveLog(
        string $event,
        string $message,
        object|array|null $data = [],
        ?string $log_name = null,
        Model|int|string|null $causedBy = null,
        ?Model $performedOn = null,
    ) {
        activity($log_name)
            // ->causedBy($causedBy)
            // ->performedOn($performedOn)
            ->event($event)
            ->withProperties($data)
            ->log($message);
    }
}
