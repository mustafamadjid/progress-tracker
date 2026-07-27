<?php

namespace App\Features\Roadmap\DTOs;

use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\RoadmapItem;

final readonly class DashboardData
{
    /**
     * @param  LevelDetailData[]  $levels
     */
    public function __construct(
        public LearningPath $learningPath,
        public ProgressResult $overallProgress,
        public array $levels,
        public ?LevelDetailData $currentLevel,
        public ?LevelDetailData $nextLevel,
        public ?RoadmapItem $nextItem,
        public int $completedLevels,
        public int $totalLevels,
    ) {}

    public function hasLearningItems(): bool
    {
        return $this->overallProgress->totalItems > 0;
    }

    public function isAllCompleted(): bool
    {
        return $this->hasLearningItems()
            && $this->completedLevels === $this->totalLevels;
    }
}
