<?php

namespace Src\Appointment\Infrastructure\Eloquent\Models\Appointment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Src\Appointment\Infrastructure\Eloquent\Models\Platform\Platform;
use Src\Appointment\Infrastructure\Database\Factories\AppointmentFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User; 
use Src\Transportist\Infrastructure\Eloquent\Models\Transportist;

class Appointment extends Model
{
    use SoftDeletes;
    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];


    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'products' => 'array',
    ];
    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory(): Factory
    {
        return AppointmentFactory::new();
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id'); // FK: appointments.user_id -> users.id
    }

    public function transportist(): BelongsTo
    {
        // appointments.codigo  -> transportists.codigo
        return $this->belongsTo(Transportist::class, 'codigo', 'codigo');
    }


}
