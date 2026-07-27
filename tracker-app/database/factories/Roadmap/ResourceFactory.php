<?php

namespace Database\Factories\Roadmap;

use App\Features\Roadmap\Models\Resource;
use App\Features\Roadmap\Models\RoadmapItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'roadmap_item_id' => RoadmapItem::factory(),
            'title' => fake()->words(3, true),
            'url' => fake()->url(),
            'provider' => 'Official Docs',
            'resource_type' => 'documentation',
            'language' => 'en',
            'is_free' => true,
            'position' => 1,
        ];
    }
}
