<?php

namespace App\Http\Resources;

use App\Http\Resources\TopicResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->when($request->is('api/v1/categories*'), $this->description),
            'show_in_sidebar' => $this->show_in_sidebar,
            'contents_count' => $this->when($this->contents_count !== null, $this->contents_count),
            'topics' => TopicResource::collection($this->whenLoaded('topics')),
        ];
    }
}