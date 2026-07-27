<?php

namespace App\Features\Roadmap\Livewire;

use App\Features\Roadmap\Actions\ToggleRoadmapItemCompletionAction;
use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Services\ProgressCalculatorService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class LevelDetailPage extends Component
{
    public LearningPath $learningPath;

    public Level $level;

    public ?string $errorMessage = null;

    public function mount(LearningPath $learningPath, Level $level): void
    {
        abort_unless($learningPath->status === LearningPathStatus::Published->value, 404);
        abort_unless($level->learning_path_id === $learningPath->id, 404);

        $this->learningPath = $learningPath;
        $this->level = $level;
        $this->loadLevel();
    }

    public function toggle(int $roadmapItemId, ToggleRoadmapItemCompletionAction $action): void
    {
        $this->errorMessage = null;

        $item = RoadmapItem::query()
            ->whereKey($roadmapItemId)
            ->where('level_id', $this->level->id)
            ->firstOrFail();

        try {
            $action->execute($item);
            $this->loadLevel();
        } catch (\Throwable $exception) {
            report($exception);
            $this->errorMessage = 'Progress gagal disimpan. Coba ulangi.';
        }
    }

    public function render(ProgressCalculatorService $calculator): View
    {
        $progress = $calculator->calculateLevelProgress($this->level);
        $hasResources = $this->level->roadmapItems->contains(
            fn (RoadmapItem $item) => $item->resources->isNotEmpty(),
        );

        return view('features.roadmap.livewire.level-detail-page', compact('progress', 'hasResources'));
    }

    private function loadLevel(): void
    {
        $this->level = $this->level->refresh()->load([
            'roadmapItems.progress',
            'roadmapItems.resources',
            'prerequisite',
        ]);
    }
}
