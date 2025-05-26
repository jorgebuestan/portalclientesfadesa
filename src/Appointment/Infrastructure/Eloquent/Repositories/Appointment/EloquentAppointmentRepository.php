<?php

namespace Src\Appointment\Infrastructure\Eloquent\Repositories\Appointment;

use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;
use Src\Appointment\Infrastructure\Eloquent\Mappers\Appointment\AppointmentMapper;
use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;

class EloquentAppointmentRepository extends EloquentRepositoryAbstract implements AppointmentRepository
{
    public function entity()
    {
        return Appointment::class;
    }

    public function mapper()
    {
        return AppointmentMapper::class;
    }
    public function getCountByDate(string $date, int $userId): int
    {
        return $this->entity
            ->query()
            ->where('date', $date)
            ->where('user_id', $userId)
            ->count();
    }

    public function validateSlot(int $platformId, string $date, string $startTime, string $endTime)
    {
        return $this->entity
            ->query()
            ->where('platform_id', $platformId)
            ->where('date', $date)
            ->where(function ($query) use ($startTime, $endTime) {
                $query
                    ->where('start_time', '<=', $startTime)
                    ->where('end_time', '>=', $endTime);
            })
            ->count();
    }
    public function delete(int $appointmentId)
    {
        $this->entity
            ->find($appointmentId)
            ->delete();
    }
}
