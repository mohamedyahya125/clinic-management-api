<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    protected $fillable = [
        'appointment_id',
        'weight',
        'blood_pressure',
        'temperature',
        'reason',
        'examination',
        'diagnosis',
        'notes',
        'recommendations',
    ];
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
