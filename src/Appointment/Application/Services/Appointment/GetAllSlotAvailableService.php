<?php

namespace Src\Appointment\Application\Services\Appointment;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\PlatformSchedule;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\PlatformWeeklySchedule;

class GetAllSlotAvailableService
{
    public function execute(int $platformId, string $date): array
    {
        $anden = Platform::findOrFail($platformId);
        $slotMinutes = ($anden->slot_duration ?? 30);

        $parsedDate = Carbon::parse($date)->format('Y-m-d');

        // 1. Horario especial para ese día
        $schedules = PlatformSchedule::where('platform_id', $platformId)
            ->where('date', $parsedDate)
            ->get();


        // 2. Si no hay especiales, usar el semanal
        if ($schedules->isEmpty()) {
            $dayOfWeek = Carbon::parse($parsedDate)->dayOfWeek;
            $schedules = PlatformWeeklySchedule::where('platform_id', $platformId)
                ->where('day_of_week', $dayOfWeek)
                ->get();
        }

        if ($schedules->isEmpty()) return [];
        // 3. Obtener citas ocupadas
        $appointments = Appointment::query()
            ->select('date', 'start_time', 'end_time')
            ->where('platform_id', $platformId)
            ->where('date', $parsedDate)
            ->get();

        $slots = [];

        foreach ($schedules as $schedule) {
            $start = Carbon::parse("{$parsedDate} {$schedule->start_time}");
            $end = Carbon::parse("{$parsedDate} {$schedule->end_time}");
            $dates =  CarbonPeriod::create($start, $slotMinutes . ' minutes', $end);
            foreach ($dates as $datePeriod) {
                $slots[] = [
                    'start' => $datePeriod->format('H:i'),
                    'end' => $datePeriod->clone()->addMinutes($slotMinutes)->format('H:i'),
                    'blocked' => now()->diffInHours($datePeriod) < 3,
                    'isOccupied' => $appointments->contains(function ($appt) use ($datePeriod, $slotMinutes) {
                        $apptStart = Carbon::parse("{$appt->date} {$appt->start_time}");
                        $apptEnd = Carbon::parse("{$appt->date} {$appt->end_time}");
                        return $datePeriod->lt($apptEnd) && $datePeriod->clone()->addMinutes($slotMinutes)->gt($apptStart);
                    }),
                ];
            }
        }
        return $slots;
    }
}
