<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InsuranceInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'patient_id' => $this->patient_id,
            'membership_number' => $this->membership_number,
            'company_name' => $this->company_name,
            'expiry_date' => $this->expiry_date,
            'coverage_percentage' => $this->coverage_percentage
        ];
    }
}
