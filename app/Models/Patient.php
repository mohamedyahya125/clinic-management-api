<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    protected $fillable = [
        'name',
        'patient_type',
        'nationality',
        'phone',
        'email'
    ];
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
    public function emergencyContact(): HasOne
    {
        return $this->hasOne(EmergencyContact::class);
    }
    public function insuranceInfo(): HasOne
    {
        return $this->hasOne(InsuranceInfo::class);
    }
    public function chronicDiseases(): HasMany
    {
        return $this->hasMany(ChronicDisease::class);
    }
    public function allergies(): HasMany
    {
        return $this->hasMany(Allergy::class);
    }
    public function medications(): HasMany
    {
        return $this->hasMany(Medication::class);
    }
    public function surgeries(): HasMany
    {
        return $this->hasMany(Surgery::class);
    }
    public function familyHistories(): HasMany
    {
        return $this->hasMany(FamilyHistory::class);
    }
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}
