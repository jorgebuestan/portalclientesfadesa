<?php

namespace Src\Appointment\Application\Services\Appointment;

use Src\Appointment\Application\Dtos\AppointmentDto;
use Src\Appointment\Domain\Exceptions\AppointmentOccupiedException;
use Src\Appointment\Domain\Exceptions\AppointmentExcededLimitException;
use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;
use Illuminate\Support\Facades\Mail;

class AppointmentStoreService
{
    public function __construct(
        protected AppointmentRepository $repository,
        protected AppointmentSlotValidateService $appointmentSlotValidateService
    ) {}
    /*public function execute(AppointmentDto $appointmentDto)
    {
        if ($this->appointmentSlotValidateService->execute(
            $appointmentDto->platformId,
            $appointmentDto->date,
            $appointmentDto->startTime,
            $appointmentDto->endTime
        )) {
            throw new AppointmentOccupiedException('El horario seleccionado ya esta ocupado');
        }
        $countAppointment = $this->repository->getCountByDate($appointmentDto->date, $appointmentDto->userId);
        if ($countAppointment >= 5)
            throw new AppointmentExcededLimitException('No se puede crear mas de 5 turnos por dia');
        $data = $appointmentDto->toArray();
        $this->repository->store($data);
    }*/
    public function execute(AppointmentDto $appointmentDto)
    {
        if ($this->appointmentSlotValidateService->execute(
            $appointmentDto->platformId,
            $appointmentDto->date,
            $appointmentDto->startTime,
            $appointmentDto->endTime
        )) {
            throw new AppointmentOccupiedException('El horario seleccionado ya esta ocupado');
        } 

        $data = $appointmentDto->toArray();

        $codigo = strtoupper(bin2hex(random_bytes(4))); // Código de 8 caracteres
        $data['codigo'] = $codigo;

        $this->repository->store($data);

        // Enviar el código por correo
        Mail::raw("Su código de validación es: $codigo", function ($message) use ($data) {
            $message->to('jorge.buestan.v@gmail.com')->subject('Código de confirmación');
        });
    }
}
