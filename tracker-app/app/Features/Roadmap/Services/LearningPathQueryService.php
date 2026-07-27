<?php

namespace App\Features\Roadmap\Services;

use App\Features\Roadmap\DTOs\DashboardData;
use App\Features\Roadmap\DTOs\LevelDetailData;
use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Enums\ProgressStatus;
use App\Features\Roadmap\Models\LearningPath;
use App\Features\Roadmap\Models\Level;

class LearningPathQueryService
{
    public function __construct(
        private readonly ProgressCalculatorService $calculator,
    ) {}

    public function getPublishedDashboard(): ?DashboardData
    {
        $path = $this->loadPublishedPath();

        return $path ? $this->buildDashboardData($path) : null;
    }

    public function loadPublishedPath(): ?LearningPath
    {
        return LearningPath::query()
            ->where('status', LearningPathStatus::Published->value)
            ->with(['levels' => function ($query) {
                $query->orderBy('position')->with(['requiredItems' => fn ($q) => $q->orderBy('position')->with('progress')]);
            }])
            ->orderBy('id')
            ->first();
    }

    public function buildDashboardData(LearningPath $path): DashboardData
    {
        $levelDetailList = $path->levels->map(function (Level $level): LevelDetailData {
            return new LevelDetailData(
                $level,
                $this->calculator->calculateLevelProgress($level),
            );
        })->all();

        $completedLevels = 0;
        $currentLevel = null;
        $nextLevel = null;

        foreach ($levelDetailList as $levelData) {
            $status = $levelData->progress->status();

            if ($status === ProgressStatus::Completed) {
                $completedLevels++;
            }

            if ($currentLevel === null && $status === ProgressStatus::InProgress) {
                $currentLevel = $levelData;
            }

            if ($nextLevel === null && $status !== ProgressStatus::Completed) {
                $nextLevel = $levelData;
            }
        }

        $nextItem = $this->calculator->getNextItem($path);

        if ($nextItem !== null) {
            $nextItem->setRelation('level', $path->levels->firstWhere('id', $nextItem->level_id));
        }

        return new DashboardData(
            learningPath: $path,
            overallProgress: $this->calculator->calculateLearningPathProgress($path),
            levels: $levelDetailList,
            currentLevel: $currentLevel,
            nextLevel: $nextLevel,
            nextItem: $nextItem,
            completedLevels: $completedLevels,
            totalLevels: count($levelDetailList),
        );
    }
}
