<?php

namespace App\Features\Roadmap\Services;

use App\Features\Roadmap\DTOs\ProgressResult;
use App\Features\Roadmap\Enums\ProgressStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;
use App\Features\Roadmap\Models\RoadmapItem;

class ProgressCalculatorService
{
    public function calculateLevelProgress(Level $level): ProgressResult
    {
        $items = $level->requiredItems;
        $totalWeight = $items->sum('weight');

        if ($totalWeight == 0) {
            return new ProgressResult(0, 0, 0, 0, 0);
        }

        $completedItems = $items->filter(fn ($item) => $item->progress?->is_completed);
        $completedWeight = $completedItems->sum('weight');
        $percentage = (int) round(($completedWeight / $totalWeight) * 100);

        return new ProgressResult(
            max(0, min(100, $percentage)),
            (float) $completedWeight,
            (float) $totalWeight,
            $completedItems->count(),
            $items->count(),
        );
    }

    public function calculateLearningPathProgress(LearningPath $path): ProgressResult
    {
        $items = $path->levels->flatMap->requiredItems;
        $totalWeight = $items->sum('weight');

        if ($totalWeight == 0) {
            return new ProgressResult(0, 0, 0, 0, 0);
        }

        $completedItems = $items->filter(fn ($item) => $item->progress?->is_completed);
        $completedWeight = $completedItems->sum('weight');
        $percentage = (int) round(($completedWeight / $totalWeight) * 100);

        return new ProgressResult(
            max(0, min(100, $percentage)),
            (float) $completedWeight,
            (float) $totalWeight,
            $completedItems->count(),
            $items->count(),
        );
    }

    public function getLevelStatus(Level $level): ProgressStatus
    {
        $progress = $this->calculateLevelProgress($level);

        return match (true) {
            $progress->totalItems === 0 || $progress->completedItems === 0 => ProgressStatus::NotStarted,
            $progress->completedItems === $progress->totalItems => ProgressStatus::Completed,
            default => ProgressStatus::InProgress,
        };
    }

    public function getLearningPathStatus(LearningPath $path): ProgressStatus
    {
        $progress = $this->calculateLearningPathProgress($path);

        return match (true) {
            $progress->totalItems === 0 || $progress->completedItems === 0 => ProgressStatus::NotStarted,
            $progress->completedItems === $progress->totalItems => ProgressStatus::Completed,
            default => ProgressStatus::InProgress,
        };
    }

    public function getNextItem(LearningPath $path): ?RoadmapItem
    {
        return $path->levels
            ->flatMap->requiredItems
            ->first(fn (RoadmapItem $item) => ! $item->progress?->is_completed);
    }
}