<?php

use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;

test('devops seeder creates 14 levels with at least one project each', function () {
    $this->artisan('db:seed', ['--class' => \Database\Seeders\DevOps\DevOpsLearningPathSeeder::class])
        ->assertExitCode(0);

    $path = LearningPath::where('slug', 'devops-engineering')->first();
    expect($path)->not->toBeNull();

    $levels = $path->levels()->get();
    expect($levels)->toHaveCount(14)
        ->and($levels->count())->toBe(14);

    foreach ($levels as $level) {
        $project = $level->roadmapItems()->where('item_type', 'project')->exists();
        expect($project)->toBeTrue("Level '{$level->title}' tidak punya project.");
    }
});

test('devops seeder can run twice without duplicating', function () {
    $this->artisan('db:seed', ['--class' => \Database\Seeders\DevOps\DevOpsLearningPathSeeder::class]);
    $firstCount = RoadmapItem::count();

    $this->artisan('db:seed', ['--class' => \Database\Seeders\DevOps\DevOpsLearningPathSeeder::class]);
    $secondCount = RoadmapItem::count();

    expect($secondCount)->toBe($firstCount);
});