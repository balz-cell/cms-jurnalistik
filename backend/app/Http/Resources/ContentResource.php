<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content, // <-- UBAH INI, tampilkan selalu
            'thumbnail' => $this->thumbnail_url,
            'status' => $this->status?->value,
            'status_label' => $this->status?->label(),
            'is_featured' => $this->is_featured,
            'view_count' => $this->view_count,
            'like_count' => $this->when($this->likes_count !== null, $this->likes_count ?? $this->like_count),
            'comment_count' => $this->when($this->comments_count !== null, $this->comments_count ?? $this->comment_count),
            'reading_time' => $this->reading_time,
            'published_at' => $this->published_at?->format('Y-m-d H:i:s'),
            'published_at_diff' => $this->published_at?->diffForHumans(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),

            // Relationships
            'author' => new UserResource($this->whenLoaded('author')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'topics' => TopicResource::collection($this->whenLoaded('topics')),

            // User interaction status
            'is_liked' => $this->when($this->is_liked !== null, $this->is_liked),
        ];
    }
}