<?php

namespace Src\Appointment\Application\Services\Appointment;

use Src\Appointment\Application\Dtos\AppointmentDto;
use Src\Appointment\Domain\Contracts\Repositories\Appointment\AppointmentRepository;
use Src\Appointment\Domain\Contracts\Repositories\PlatformRepository;
use Src\Appointment\Domain\Contracts\Repositories\LocationRepository;
use Src\Appointment\Domain\Exceptions\AppointmentOccupiedException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Src\Appointment\Infrastructure\Notifications\AppointmentTokenNotification;

class AppointmentStoreService
{
    public function __construct(
        protected AppointmentRepository $repository,
        protected AppointmentSlotValidateService $appointmentSlotValidateService,
        protected PlatformRepository $platformRepository,
        protected LocationRepository $locationRepository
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
        Log::info('🔵 INICIO GUARDADO DE CITA', ['fecha' => $appointmentDto->date]);

        // Verificar si el horario está ocupado
        if ($this->appointmentSlotValidateService->execute(
            $appointmentDto->platformId,
            $appointmentDto->date,
            $appointmentDto->startTime,
            $appointmentDto->endTime
        )) {
            Log::warning('⛔ Horario ya ocupado', [
                'platformId' => $appointmentDto->platformId,
                'fecha' => $appointmentDto->date,
                'hora' => $appointmentDto->startTime . '-' . $appointmentDto->endTime
            ]);
            throw new AppointmentOccupiedException('El horario seleccionado ya está ocupado');
        }

        // Convertir datos y generar código
        $data = $appointmentDto->toArray();
        $codigo = strtoupper(bin2hex(random_bytes(4)));
        $data['codigo'] = $codigo;

        try {
            $this->repository->store($data);
            Log::info('✅ Cita almacenada con éxito', ['codigo' => $codigo]);
        } catch (\Throwable $e) {
            Log::error('❌ Error al guardar la cita', ['exception' => $e->getMessage()]);
            throw $e;
        }

        $user = Auth::user();
        Log::info('👤 Usuario autenticado', ['user_id' => $user->id, 'email' => $user->email]);

        // Obtener datos de plataforma
        $anden = 'Desconocido';
        $locationName = 'Desconocida';

        try {
            $platform = $this->platformRepository->find($appointmentDto->platformId);
            $anden = $platform?->name ?? 'Desconocido';

            if ($platform?->locationId) {
                $location = $this->locationRepository->find($platform->locationId);
                $locationName = $location?->name ?? 'Desconocida';
            }

            Log::info('📦 Plataforma y Localidad obtenidas', [
                'anden' => $anden,
                'localidad' => $locationName
            ]);
        } catch (\Throwable $e) {
            Log::error('❌ Error al obtener plataforma/localidad', ['exception' => $e->getMessage()]);
        }

        // Preparar y enviar correo
        try {

            $products = $data['products'] ?? [];
            if (is_string($products)) {
                $decoded = json_decode($products, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $products = $decoded;
                } else {
                    $products = [];
                }
            }

            $details = [
                'anden'     => $anden,
                'localidad' => $locationName,
                'hora'      => $appointmentDto->startTime . ' - ' . $appointmentDto->endTime,
                'products'  => $products, 
            ];

            $user->notify(new AppointmentTokenNotification($codigo, $details));

            Log::info('📧 Notificación enviada con éxito', ['email' => $user->email]);
        } catch (\Throwable $e) {
            Log::error('❌ Error al enviar la notificación', ['exception' => $e->getMessage()]);
        }

        Log::info('🟢 FIN GUARDADO DE CITA');
    }
}
