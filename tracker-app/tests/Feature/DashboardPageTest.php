<?php

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;

test('dashboard displays correct statistics', function () {
    $path = LearningPath::factory()->create();
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);
    $item = RoadmapItem::factory()->for($level)->create(['position' => 1, 'weight' => 1]);

    $this->get(route('dashboard'))
        ->assertSee($path->title)
        ->assertSee('0%');

    RoadmapItemProgress::create(['roadmap_item_id' => $item->id, 'is_completed' => true, 'completed_at' => now()]);

    $this->get(route('dashboard'))
        ->assertSee('100%');
});

test('dashboard shows no published roadmap empty state', function () {
    LearningPath::factory()->create(['status' => LearningPathStatus::Draft->value]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Belum ada roadmap aktif')
        ->assertSee('DevOpsLearningPathSeeder');
});

test('dashboard shows no level empty state', function () {
    LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Roadmap belum memiliki level')
        ->assertSee('Roadmap belum memiliki item wajib');
});

test('dashboard shows completed roadmap copy', function () {
    $path = LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);
    $level = Level::factory()->for($path, 'learningPath')->create(['position' => 1]);
    $item = RoadmapItem::factory()->for($level)->create(['position' => 1]);
    RoadmapItemProgress::query()->create([
        'roadmap_item_id' => $item->id,
        'is_completed' => true,
        'completed_at' => now(),
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Roadmap selesai')
        ->assertSee('Semua item wajib sudah selesai');
});

test('dashboard includes lightweight loading skeleton markup', function () {
    LearningPath::factory()->create(['status' => LearningPathStatus::Published->value]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('wire:loading.delay', false)
        ->assertSee('animate-pulse', false);
});
