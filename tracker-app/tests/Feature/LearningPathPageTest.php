<?php

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;

test('root redirects to dashboard', function () {
    $this->get('/')->assertRedirect('/dashboard');
});

test('dashboard accessible without login', function () {
    $this->get(route('dashboard'))->assertOk();
});

test('dashboard shows empty roadmap state', function () {
    LearningPath::query()->delete();
    $this->get(route('dashboard'))->assertSee('Roadmap belum tersedia');
});

test('dashboard displays overall percentage and level counts', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);
    $item = RoadmapItem::factory()->for($level)->create(['position' => 1, 'weight' => 1]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee($path->title)
        ->assertSee('0%')
        ->assertSee('0 / 1 level selesai');

    RoadmapItemProgress::query()->create([
        'roadmap_item_id' => $item->id,
        'is_completed' => true,
        'completed_at' => now(),
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('100%')
        ->assertSee('Roadmap selesai');
});

test('published learning path can be viewed', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);
    RoadmapItem::factory()->for($level)->create(['position' => 1]);

    $this->get(route('learning-paths.show', $path))
        ->assertOk()
        ->assertSee($path->title);
});

test('draft learning path cannot be viewed', function () {
    $draft = LearningPath::factory()->create(['status' => LearningPathStatus::Draft->value]);

    $this->get(route('learning-paths.show', $draft))->assertNotFound();
});
