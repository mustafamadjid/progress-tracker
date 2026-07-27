<?php

namespace Database\Factories\Roadmap;

use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RoadmapItemFactory extends Factory
{
    protected $model = RoadmapItem::class;

    public function definition(): array
    {
        $title = fake()->unique()->words(4, true);

        return [
            'level_id' => Level::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'item_type' => 'lesson',
            'description' => fake()->sentence(),
            'content' => [],
            'position' => 1,
            'estimated_minutes' => 30,
            'weight' => 1,
            'is_required' => true,
        ];
    }

    public function project(): static
    {
        return $this->state(fn () => [
            'item_type' => 'project',
            'weight' => 2,
        ]);
    }

    public function optional(): static
    {
        return $this->state(fn () => ['is_required' => false]);
    }
}