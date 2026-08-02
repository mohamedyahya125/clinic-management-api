<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $fillable = [
        'appointment_id',
        'amount',
        'status',
        'paid_at',
        'payment_method'
    ];
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
