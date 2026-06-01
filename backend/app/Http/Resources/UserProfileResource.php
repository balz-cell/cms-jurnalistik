<?php

namespace App\Http\Resources;

use App\Http\Resources\AnggotaJurnalResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfileResource extends JsonResource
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
            'anggota_jurnal' => new AnggotaJurnalResource($this->whenLoaded('anggotaJurnal')),
            'stats' => [
                'contents_count' => $this->when($this->contents_count !== null, $this->contents_count ?? 0),
                'comments_count' => $this->when($this->comments_count !== null, $this->comments_count ?? 0),
                'likes_count' => $this->when($this->likes_count !== null, $this->likes_count ?? 0),
            ],
            'joined_at' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}