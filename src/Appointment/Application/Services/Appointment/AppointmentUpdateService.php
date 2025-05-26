<?php

namespace Src\Appointment\Application\Services\Appointment;

use Src\Appointment\Application\Dtos\AppointmentDto;
use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;

class AppointmentUpdateService
{
    public function __construct(
        protected AppointmentRepository $repository,
    ) {}
    public function execute(int $appointmentId, AppointmentDto $appointmentDto)
    {
        $data = $appointmentDto->toArray();
        $this->repository->update($appointmentId, array_filter($data));
    }
}
