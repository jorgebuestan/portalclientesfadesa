<?php

namespace Src\Appointment\Infrastructure\Eloquent\Models\Appointment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Src\Appointment\Infrastructure\Database\Factories\AppointmentFactory;

class Appointment extends Model
{
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;
    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): Factory
    {
        return AppointmentFactory::new();
    }
}
