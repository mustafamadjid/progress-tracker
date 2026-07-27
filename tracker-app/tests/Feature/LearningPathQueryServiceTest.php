<?php

use App\Features\Roadmap\Enums\ProgressStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;
use App\Features\Roadmap\Services\LearningPathQueryService;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->path = LearningPath::factory()->create();
    $this->levelOne = Level::factory()->for($this->path, 'learningPath')->create(['position' => 1]);
    $this->levelTwo = Level::factory()->for($this->path, 'learningPath')->create(['position' => 2]);
});

test('dashboard summary selects in progress level and first incomplete item', function () {
    $completedItem = RoadmapItem::factory()->for($this->levelOne)->create(['position' => 1]);
    $nextItem = RoadmapItem::factory()->for($this->levelOne)->create(['position' => 2]);
    RoadmapItem::factory()->for($this->levelTwo)->create(['position' => 1]);
    RoadmapItemProgress::query()->create([
        'roadmap_item_id' => $completedItem->id,
        'is_completed' => true,
        'completed_at' => now(),
    ]);

    $query = app(LearningPathQueryService::class);
    $dashboard = $query->buildDashboardData($query->loadPublishedPath());

    expect($dashboard->currentLevel?->level->is($this->levelOne))->toBeTrue()
        ->and($dashboard->nextItem?->is($nextItem))->toBeTrue()
        ->and($dashboard->overallProgress->status())->toBe(ProgressStatus::InProgress);
});

test('dashboard summary recommends first level when roadmap has not started', function () {
    $firstItem = RoadmapItem::factory()->for($this->levelOne)->create(['position' => 1]);
    RoadmapItem::factory()->for($this->levelTwo)->create(['position' => 1]);

    $query = app(LearningPathQueryService::class);
    $dashboard = $query->buildDashboardData($query->loadPublishedPath());

    expect($dashboard->currentLevel)->toBeNull()
        ->and($dashboard->nextLevel?->level->is($this->levelOne))->toBeTrue()
        ->and($dashboard->nextItem?->is($firstItem))->toBeTrue();
});

test('dashboard summary reports completed roadmap without next item', function () {
    $firstItem = RoadmapItem::factory()->for($this->levelOne)->create(['position' => 1]);
    $secondItem = RoadmapItem::factory()->for($this->levelTwo)->create(['position' => 1]);

    foreach ([$firstItem, $secondItem] as $item) {
        RoadmapItemProgress::query()->create([
            'roadmap_item_id' => $item->id,
            'is_completed' => true,
            'completed_at' => now(),
        ]);
    }

    $query = app(LearningPathQueryService::class);
    $dashboard = $query->buildDashboardData($query->loadPublishedPath());

    expect($dashboard->isAllCompleted())->toBeTrue()
        ->and($dashboard->completedLevels)->toBe(2)
        ->and($dashboard->nextItem)->toBeNull();
});

test('published path query uses bounded eager loaded queries', function () {
    RoadmapItem::factory()->for($this->levelOne)->create(['position' => 1]);
    RoadmapItem::factory()->for($this->levelTwo)->create(['position' => 1]);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $path = app(LearningPathQueryService::class)->loadPublishedPath();
    $queryCount = count(DB::getQueryLog());
    DB::disableQueryLog();

    expect($path)->not->toBeNull()
        ->and($queryCount)->toBeLessThanOrEqual(4);
});
