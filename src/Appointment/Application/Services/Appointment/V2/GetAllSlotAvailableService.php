<?php

namespace Src\Appointment\Application\Services\Appointment\V2;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Collection;
use Src\Appointment\Application\Dtos\SlotDto;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Infrastructure\Eloquent\Models\Appointment\Appointment;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\PlatformSchedule;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\PlatformWeeklySchedule;

class GetAllSlotAvailableService
{
    public function execute(int $locationId, string $date): array
    {
        $anden = Platform::where('location_id', $locationId)->get();
        $ids = $anden->pluck('id')->toArray();
        $slotMinutes = (30);

        $parsedDate = Carbon::parse($date)->format('Y-m-d');

        // 1. Horario especial para ese día
        $schedules = PlatformSchedule::whereIn('platform_id', $ids)
            ->where('date', $parsedDate)
            ->get();


        // 2. Si no hay especiales, usar el semanal
        if ($schedules->isEmpty()) {
            $dayOfWeek = Carbon::parse($parsedDate)->dayOfWeek;
            $schedules = PlatformWeeklySchedule::whereIn('platform_id', $ids)
                ->where('day_of_week', $dayOfWeek)
                ->get();
        }

        if ($schedules->isEmpty()) return [];
        // 3. Obtener citas ocupadas
        $appointments = Appointment::query()
            ->select('date', 'start_time', 'end_time', 'platform_id')
            ->whereIn('platform_id', $ids)
            ->where('date', $parsedDate)
            ->get();

        $start = Carbon::parse("{$parsedDate} {$schedules->sortBy('start_time')->first()->start_time}");
        $end = Carbon::parse("{$parsedDate} {$schedules->sortBy('end_time')->last()->end_time}");
        $dates =  CarbonPeriod::create($start, $slotMinutes . ' minutes', $end);
        $slots = $this->getAndensAvailable($dates, $anden, $appointments, $slotMinutes);
        return $slots;
    }
    public function getAndensAvailable(
        CarbonPeriod $dates,
        Collection $anden,
        Collection $appointments,
        int $slotMinutes
    ): array {
        $slots = [];
        foreach ($dates as $datePeriod) {
            $slots[] = SlotDto::from([
                'start' => $datePeriod->format('H:i'),
                'end' => $datePeriod->clone()->addMinutes($slotMinutes)->format('H:i'),
                'blocked' => now()->diffInHours($datePeriod) < 3,
                'andensAvailable' => $anden->where(function ($platform) use ($appointments, $datePeriod, $slotMinutes) {
                    return !$appointments->where('platform_id', $platform->id)
                        ->contains(function ($appt) use ($datePeriod, $slotMinutes) {
                            $apptStart = Carbon::parse("{$appt->date} {$appt->start_time}");
                            $apptEnd = Carbon::parse("{$appt->date} {$appt->end_time}");
                            return $datePeriod->lt($apptEnd) && $datePeriod->clone()->addMinutes($slotMinutes)->gt($apptStart);
                        });
                })->pluck('id')->toArray(),
                'isOccupied' => $anden->every(function ($platform) use ($appointments, $datePeriod, $slotMinutes) {
                    return $appointments->where('platform_id', $platform->id)
                        ->contains(function ($appt) use ($datePeriod, $slotMinutes) {
                            $apptStart = Carbon::parse("{$appt->date} {$appt->start_time}");
                            $apptEnd = Carbon::parse("{$appt->date} {$appt->end_time}");
                            return $datePeriod->lt($apptEnd) && $datePeriod->clone()->addMinutes($slotMinutes)->gt($apptStart);
                        });
                }),
            ]);
        }
        return $slots;
    }
}
