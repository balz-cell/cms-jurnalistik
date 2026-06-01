<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nis' => $this->nis,
            'photo' => $this->photo_url,
            'full_name' => $this->full_name ?? $this->user?->full_name,
            'position' => $this->position,
            'divisions' => DivisionResource::collection($this->whenLoaded('divisions')),
        ];
    }
}
