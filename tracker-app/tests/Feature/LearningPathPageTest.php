<?php

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Livewire\LevelDetailPage;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;


beforeEach(function () {
    $this->path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
});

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

test('published learning path can be viewed', function () {
    $level = Level::factory()->for($this->path, 'learningPath')->create(['position' => 1]);
    RoadmapItem::factory()->for($level)->create(['position' => 1]);

    $this->get(route('learning-paths.show', $this->path))
        ->assertOk()
        ->assertSee($this->path->title);
});

test('draft learning path cannot be viewed', function () {
    $draft = LearningPath::factory()->create(['status' => LearningPathStatus::Draft->value]);

    $this->get(route('learning-paths.show', $draft))->assertNotFound();
});

test('level detail only opens when level belongs to path', function () {
    $otherPath = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $otherLevel = Level::factory()->for($otherPath, 'learningPath')->create(['position' => 1]);
    Level::factory()->for($this->path, 'learningPath')->create(['position' => 1]);

    $this->get(route('learning-paths.levels.show', [$this->path, $otherLevel]))->assertNotFound();
});

test('level detail page can toggle item completion via livewire', function () {
    $level = Level::factory()->for($this->path, 'learningPath')->create(['position' => 1]);
    $item = RoadmapItem::factory()->for($level)->create(['position' => 1]);

    Livewire\Livewire::test(LevelDetailPage::class, ['learningPath' => $this->path, 'level' => $level])
        ->call('toggle', $item->id)
        ->assertHasNoErrors();

    expect(RoadmapItemProgress::where('roadmap_item_id', $item->id)->value('is_completed'))->toBeTrue();
});