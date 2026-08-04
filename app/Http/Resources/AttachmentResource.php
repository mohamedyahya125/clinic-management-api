<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttachmentResource extends JsonResource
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
            'title' => $this->title,
            'type' => $this->type,
            'file_path' => $this->file_path,
            'notes' => $this->notes,
        ];
    }
}
