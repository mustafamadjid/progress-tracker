<?php

namespace Database\Factories\Roadmap;

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class LearningPathFactory extends Factory
{
    protected $model = LearningPath::class;

    public function definition(): array
    {
        $title = fake()->unique()->words(3, true);

        return [
            'title' => Str::title($title),
            'slug' => Str::slug($title),
            'description' => fake()->sentence(),
            'difficulty' => 'mixed',
            'estimated_minutes' => 600,
            'status' => LearningPathStatus::Published->value,
            'version' => 1,
            'published_at' => now(),
        ];
    }
}