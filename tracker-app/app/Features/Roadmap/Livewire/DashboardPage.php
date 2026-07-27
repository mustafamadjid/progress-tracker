<?php

namespace App\Features\Roadmap\Livewire;

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Services\ProgressCalculatorService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class DashboardPage extends Component
{
    public ?LearningPath $path = null;

    public function mount(): void
    {
        $this->path = LearningPath::query()
            ->where('status', LearningPathStatus::Published->value)
            ->with('levels.requiredItems.progress')
            ->orderBy('id')
            ->first();
    }

    public function render(ProgressCalculatorService $calculator): View
    {
        $progress = $this->path ? $calculator->calculateLearningPathProgress($this->path) : null;
        $nextItem = $this->path ? $calculator->getNextItem($this->path) : null;
        $levels = $this->path
            ? $this->path->levels->map(fn ($level) => [
                'model' => $level,
                'progress' => $calculator->calculateLevelProgress($level),
                'status' => $calculator->getLevelStatus($level)->value,
            ])
            : collect();

        return view('features.roadmap.livewire.dashboard-page', compact('progress', 'nextItem', 'levels'));
    }
}