<?php

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;

test('root redirects to dashboard', function () {
    $this->get('/')->assertRedirect('/dashboard');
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

test('empty level state when path has no level', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);

    $this->get(route('learning-paths.show', $path))
        ->assertOk()
        ->assertSee('belum memiliki level');
});
