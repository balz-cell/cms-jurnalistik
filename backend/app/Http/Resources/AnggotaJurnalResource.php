<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnggotaJurnalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'nis' => $this->nis,
            'photo' => $this->photo_url,
            'full_name' => $this->full_name ?? $this->user?->full_name,
            'position' => $this->position,
            'status' => $this->status,
            'joined_at' => $this->joined_at?->format('Y-m-d'),
            'divisions' => DivisionResource::collection($this->whenLoaded('divisions')),
            'user' => new UserResource($this->whenLoaded('user')),
        ];
    }
}
