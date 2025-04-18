<?php

namespace Src\Appointment\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Src\Appointment\Infrastructure\Database\Factories\LocationFactory;

class Location extends Model
{
    /** @use HasFactory<\Database\Factories\LocationFactory> */
    use HasFactory;
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];
    protected static function newFactory(): Factory
    {
        return LocationFactory::new();
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
