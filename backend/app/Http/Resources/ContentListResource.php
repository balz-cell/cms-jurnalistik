<?php

namespace App\Http\Resources;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContentListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'thumbnail' => $this->thumbnail_url,
            'status' => $this->status?->value,
            'is_featured' => $this->is_featured,
            'view_count' => $this->view_count,
            'like_count' => $this->when($this->likes_count !== null, $this->likes_count ?? 0),
            'comment_count' => $this->when($this->comments_count !== null, $this->comments_count ?? 0),
            'reading_time' => $this->reading_time,
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'published_at_diff' => $this->published_at?->diffForHumans(),
            'author' => new UserResource($this->whenLoaded('author')),
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}