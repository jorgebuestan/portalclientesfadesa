<?php

namespace Src\Appointment\Application\Services\Appointment;

use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;

class AppointmentSlotValidateService
{
    public function __construct(
        protected AppointmentRepository $repository
    ) {}
    public function execute(int $platformId, string $date, string $startTime, string $endTime): void
    {
        $this->repository->validateSlot($platformId, $date, $startTime, $endTime);
    }
}
