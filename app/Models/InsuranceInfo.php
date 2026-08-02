<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceInfo extends Model
{
    protected $fillable = [
        'patient_id',
        'membership_number',
        'company_name',
        'expiry_date',
        'coverage_percentage'
    ];
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
