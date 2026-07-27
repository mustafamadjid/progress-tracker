<?php

use App\Features\Roadmap\Actions\ToggleRoadmapItemCompletionAction;
use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;

beforeEach(function () {
    $this->path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $this->level = Level::factory()->for($this->path, 'learningPath')->create(['position' => 1]);
    $this->item = RoadmapItem::factory()->for($this->level)->create(['position' => 1, 'weight' => 1]);
});

test('toggle marks item complete with completed_at', function () {
    $progress = app(ToggleRoadmapItemCompletionAction::class)->execute($this->item);

    expect($progress->is_completed)->toBeTrue()
        ->and($progress->completed_at)->not->toBeNull()
        ->and(RoadmapItemProgress::count())->toBe(1);
});

test('toggle is idempotent and does not duplicate record', function () {
    $action = app(ToggleRoadmapItemCompletionAction::class);
    $action->execute($this->item);
    $action->execute($this->item);

    expect(RoadmapItemProgress::count())->toBe(1);
});

test('toggle can cancel completion and clears completed_at', function () {
    $action = app(ToggleRoadmapItemCompletionAction::class);
    $action->execute($this->item);
    $progress = $action->execute($this->item);

    expect($progress->is_completed)->toBeFalse()
        ->and($progress->completed_at)->toBeNull();
});

test('toggle rejects item from non published path', function () {
    $draftPath = LearningPath::factory()->create(['status' => LearningPathStatus::Draft->value]);
    $draftLevel = Level::factory()->for($draftPath, 'learningPath')->create(['position' => 1]);
    $draftItem = RoadmapItem::factory()->for($draftLevel)->create(['position' => 1]);

    expect(fn () => app(ToggleRoadmapItemCompletionAction::class)->execute($draftItem))
        ->toThrow(\Illuminate\Validation\ValidationException::class);
});