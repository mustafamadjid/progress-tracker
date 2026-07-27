<?php

namespace App\Features\Roadmap\Livewire;

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Services\ProgressCalculatorService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class LearningPathPage extends Component
{
    public LearningPath $learningPath;

    public function mount(LearningPath $learningPath): void
    {
        abort_unless($learningPath->status === LearningPathStatus::Published->value, 404);

        $this->learningPath = $learningPath->load('levels.requiredItems.progress');
    }

    public function render(ProgressCalculatorService $calculator): View
    {
        $progress = $calculator->calculateLearningPathProgress($this->learningPath);
        $levels = $this->learningPath->levels->map(fn ($level) => [
            'model' => $level,
            'progress' => $calculator->calculateLevelProgress($level),
            'status' => $calculator->getLevelStatus($level)->value,
        ]);

        return view('features.roadmap.livewire.learning-path-page', compact('progress', 'levels'));
    }
}