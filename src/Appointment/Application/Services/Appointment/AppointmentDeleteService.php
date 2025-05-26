<?php

namespace Src\Appointment\Application\Services\Appointment;

use Carbon\Carbon;
use Src\Appointment\Domain\Exceptions\AppointmentException;
use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;

class AppointmentDeleteService
{
    public function __construct(
        protected AppointmentRepository $repository,
        protected AppointmentSlotValidateService $appointmentSlotValidateService
    ) {}
    public function execute(int $appointmentId): void
    {
        $model = $this->repository->findModel($appointmentId);
        if ($model->status != 'pendiente') {
            throw new AppointmentException('No se puede eliminar turnos con estado diferente a pendiente');
        }
        $dateStart = Carbon::parse($model->date . ' ' . $model->start_time);
        if (now()->diffInHours($dateStart) < 4) {
            throw new AppointmentException('No se puede eliminar turnos con menos de 4 horas de anticipación');
        }
        $this->repository->delete($appointmentId);
    }
}
