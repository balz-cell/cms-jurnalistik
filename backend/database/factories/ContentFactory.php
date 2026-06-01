<?php

namespace Database\Factories;

use App\Enums\ContentStatus;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ContentFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(rand(4, 8));

        return [
            'author_id' => User::factory()->kontributor(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::random(5),
            'excerpt' => fake()->paragraph(),
            'content' => $this->generateHtmlContent(),
            'thumbnail' => null,
            'status' => ContentStatus::PUBLISHED,
            'is_featured' => fake()->boolean(20),
            'published_at' => fake()->dateTimeBetween('-3 months', 'now'),
            'view_count' => fake()->numberBetween(0, 5000),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ContentStatus::DRAFT,
            'published_at' => null,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    private function generateHtmlContent(): string
    {
        $paragraphs = fake()->paragraphs(rand(3, 6));
        $html = '';

        foreach ($paragraphs as $paragraph) {
            $html .= "<p>{$paragraph}</p>\n";
        }

        if (fake()->boolean(30)) {
            $html .= "<h2>" . fake()->sentence() . "</h2>\n";
            $html .= "<p>" . fake()->paragraph() . "</p>\n";
        }

        return $html;
    }
}