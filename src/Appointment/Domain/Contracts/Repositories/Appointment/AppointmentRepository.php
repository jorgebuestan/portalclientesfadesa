<?php

namespace Src\Appointment\Domain\Contracts\Repositories\Appointment;

use Src\Shared\Domain\Contracts\Repositories\RepositoryInterface;

interface AppointmentRepository extends RepositoryInterface
{
    public function getCountByDate(string $date, int $userId): int;

    public function validateSlot(int $platformId, string $date, string $startTime, string $endTime);

    public function delete(int $appointmentId);
}
