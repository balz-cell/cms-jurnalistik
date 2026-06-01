<?php

namespace App\Services;

use App\Enums\ContentStatus;
use App\Models\Content;
use App\Models\User;

class ContentService
{
    public function __construct(
        private ImageUploadService $imageUploadService
    ) {}

    public function create(array $data, User $author): Content
    {
        $content = Content::create([
            'author_id' => $author->id,
            'category_id' => $data['category_id'] ?? null,
            'title' => $data['title'],
            'content' => $data['content'],
            'excerpt' => $data['excerpt'] ?? null,
            'status' => ContentStatus::DRAFT,
        ]);

        // Handle thumbnail
        if (isset($data['thumbnail'])) {
            $content->thumbnail = $this->imageUploadService->upload(
                $data['thumbnail'],
                'thumbnails'
            );
            $content->save();
        }

        // Attach topics
        if (!empty($data['topic_ids'])) {
            $content->topics()->sync($data['topic_ids']);
        }

        return $content->fresh(['author', 'category', 'topics']);
    }

    public function update(Content $content, array $data): Content
    {
        $updateData = array_filter($data, function ($key) {
            return in_array($key, ['title', 'category_id', 'content', 'excerpt', 'is_featured']);
        }, ARRAY_FILTER_USE_KEY);

        if (!empty($updateData)) {
            $content->fill($updateData);
        }

        // Handle thumbnail
        if (isset($data['thumbnail'])) {
            $content->thumbnail = $this->imageUploadService->upload(
                $data['thumbnail'],
                'thumbnails',
                $content->getOriginal('thumbnail')
            );
        }

        $content->save();

        // Sync topics
        if (isset($data['topic_ids'])) {
            $content->topics()->sync($data['topic_ids']);
        }

        return $content->fresh(['author', 'category', 'topics']);
    }

    public function publish(Content $content): Content
    {
        $content->update([
            'status' => ContentStatus::PUBLISHED,
            'published_at' => now(),
        ]);

        return $content;
    }

    public function archive(Content $content): Content
    {
        $content->update(['status' => ContentStatus::ARCHIVED]);
        return $content;
    }
}