<?php

namespace Database\Factories\Roadmap;

use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LevelFactory extends Factory
{
    protected $model = Level::class;

    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'learning_path_id' => LearningPath::factory(),
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'description' => fake()->sentence(),
            'objectives' => [fake()->sentence()],
            'position' => 1,
            'estimated_minutes' => 120,
        ];
    }
}