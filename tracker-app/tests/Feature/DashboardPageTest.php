<?php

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
