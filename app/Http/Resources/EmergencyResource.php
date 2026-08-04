<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmergencyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'name' => $this->name,
            'phone' => $this->phone,
            'relationship' => $this->relationship,
        ];
    }
}
