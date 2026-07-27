<?php

use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;
use App\Features\Roadmap\Services\ProgressCalculatorService;

beforeEach(function () {
    $this->service = new ProgressCalculatorService();
    $this->path = LearningPath::factory()->create();
    $this->level = Level::factory()
        ->for($this->path, 'learningPath')
        ->create(['position' => 1]);
});

test('progress is 0 when no required item completed', function () {
    RoadmapItem::factory()->for($this->level)->create(['position' => 1, 'weight' => 1]);

    $result = $this->service->calculateLevelProgress($this->level->refresh()->load('requiredItems.progress'));

    expect($result->percentage)->toBe(0)
        ->and($result->completedWeight)->toBe(0.0)
        ->and($result->completedItems)->toBe(0);
});

test('progress is 100 when all required items completed', function () {
    $item = RoadmapItem::factory()->for($this->level)->create(['position' => 1, 'weight' => 1]);
    RoadmapItemProgress::query()->create(['roadmap_item_id' => $item->id, 'is_completed' => true, 'completed_at' => now()]);

    $result = $this->service->calculateLevelProgress($this->level->refresh()->load('requiredItems.progress'));

    expect($result->percentage)->toBe(100)
        ->and($result->completedItems)->toBe(1);
});

test('optional items do not affect required progress', function () {
    RoadmapItem::factory()->for($this->level)->create(['position' => 1, 'weight' => 1]);
    $optional = RoadmapItem::factory()->for($this->level)->optional()->create(['position' => 2, 'weight' => 10]);
    RoadmapItemProgress::query()->create(['roadmap_item_id' => $optional->id, 'is_completed' => true, 'completed_at' => now()]);

    $result = $this->service->calculateLevelProgress($this->level->refresh()->load('requiredItems.progress'));

    expect($result->percentage)->toBe(0)
        ->and($result->totalItems)->toBe(1);
});

test('project weight is counted', function () {
    $lesson = RoadmapItem::factory()->for($this->level)->create(['position' => 1, 'weight' => 1]);
    RoadmapItem::factory()->for($this->level)->project()->create(['position' => 2, 'weight' => 2]);
    RoadmapItemProgress::query()->create(['roadmap_item_id' => $lesson->id, 'is_completed' => true, 'completed_at' => now()]);

    $result = $this->service->calculateLevelProgress($this->level->refresh()->load('requiredItems.progress'));

    expect($result->percentage)->toBe(33)
        ->and($result->completedWeight)->toBe(1.0)
        ->and($result->totalWeight)->toBe(3.0);
});

test('level without items returns 0', function () {
    $result = $this->service->calculateLevelProgress($this->level->refresh()->load('requiredItems.progress'));

    expect($result->percentage)->toBe(0)
        ->and($result->totalItems)->toBe(0);
});

test('overall progress uses weight total not average level percentage', function () {
    $levelTwo = Level::factory()->for($this->path, 'learningPath')->create(['position' => 2]);
    $small = RoadmapItem::factory()->for($this->level)->create(['position' => 1, 'weight' => 1]);
    RoadmapItem::factory()->for($levelTwo)->create(['position' => 1, 'weight' => 9]);
    RoadmapItemProgress::query()->create(['roadmap_item_id' => $small->id, 'is_completed' => true, 'completed_at' => now()]);

    $result = $this->service->calculateLearningPathProgress($this->path->refresh()->load('levels.requiredItems.progress'));

    expect($result->percentage)->toBe(10);
});