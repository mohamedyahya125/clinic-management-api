<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'appointment_id' => $this->appointment_id,
            'weight' => $this->weight,
            'blood_pressure' => $this->blood_pressure,
            'temperature' => $this->temperature,
            'reason' => $this->reason,
            'examination' => $this->examination,
            'diagnosis' => $this->diagnosis,
            'notes' => $this->notes,
            'recommendations' => $this->recommendations,
        ];
    }
}
