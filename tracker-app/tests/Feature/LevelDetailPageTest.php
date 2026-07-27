<?php

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Livewire\LevelDetailPage;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\Resource;
use App\Features\Roadmap\Models\RoadmapItem;

test('level detail page renders resource list', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);
    $item = RoadmapItem::factory()->for($level)->create(['position' => 1]);
    Resource::factory()->for($item, 'roadmapItem')->create([
        'title' => 'Dokumentasi Resmi',
        'resource_type' => 'documentation',
        'provider' => 'MDN',
    ]);

    $this->get(route('learning-paths.levels.show', [$path, $level]))
        ->assertOk()
        ->assertSee('Dokumentasi Resmi')
        ->assertSee('MDN')
        ->assertSee('documentation');
});

test('level detail page shows progression via toggle', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);
    $item = RoadmapItem::factory()->for($level)->create(['position' => 1, 'title' => 'Bedah Container']);

    Livewire\Livewire::test(LevelDetailPage::class, ['learningPath' => $path, 'level' => $level])
        ->assertSee('Bedah Container')
        ->call('toggle', $item->id)
        ->assertHasNoErrors()
        ->assertSee('x');
});

test('progress bar renders accessibility attributes', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);

    $this->get(route('learning-paths.levels.show', [$path, $level]))
        ->assertOk()
        ->assertSee('role="progressbar"', false)
        ->assertSee('aria-valuenow');
});
