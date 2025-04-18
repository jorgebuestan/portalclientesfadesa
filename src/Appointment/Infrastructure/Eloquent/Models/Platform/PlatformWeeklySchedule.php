<?php

namespace Src\Appointment\Infrastructure\Eloquent\Models\Platform;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Src\Appointment\Infrastructure\Database\Factories\PlatformWeeklyScheduleFactory;

class PlatformWeeklySchedule extends Model
{
    protected $table = 'platform_weekly_schedules';
    /** @use HasFactory<\Database\Factories\PlatformScheduleFactory> */
    use HasFactory;
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    protected static function newFactory(): Factory
    {
        return PlatformWeeklyScheduleFactory::new();
    }
}
