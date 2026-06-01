<?php

namespace App\Http\Resources;

use App\Http\Resources\AnggotaJurnalResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'full_name' => $this->full_name,
            'avatar' => $this->avatar_url,
            'role' => $this->role?->value,
            'role_label' => $this->role?->label(),
            'is_active' => $this->is_active,
            'last_login_at' => $this->last_login_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            // Include only when needed
            'anggota_jurnal' => new AnggotaJurnalResource($this->whenLoaded('anggotaJurnal')),
            'contents_count' => $this->when($this->contents_count !== null, $this->contents_count),
        ];
    }
}