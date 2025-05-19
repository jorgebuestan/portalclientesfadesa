<?php

namespace Src\Appointment\Application\Services\Appointment;

use Illuminate\Database\Eloquent\Model;
use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;
use Src\Appointment\Domain\Entities\Appointment\AppointmentEntity;

class AppointmentGetService
{
    public function __construct(
        protected AppointmentRepository $repository
    ) {}

    public function execute(int $appointmentId, array $relations = [], bool $isModel = false): Model|array|AppointmentEntity
    {
        if ($isModel) {
            return $this->repository->findById($appointmentId, $relations, $isModel);
        }
        return $this->repository->findOne($appointmentId, $relations, $isModel);
    }
}
