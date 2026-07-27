<?php

namespace App\Features\Roadmap\Actions;

use App\Features\Roadmap\Enums\LearningPathStatus;
use App\Features\Roadmap\Models\RoadmapItem;
use App\Features\Roadmap\Models\RoadmapItemProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ToggleRoadmapItemCompletionAction
{
    public function execute(RoadmapItem $roadmapItem): RoadmapItemProgress
    {
        $isPublished = $roadmapItem->level()
            ->whereHas('learningPath', fn ($query) => $query->where('status', LearningPathStatus::Published->value))
            ->exists();

        if (! $isPublished) {
            throw ValidationException::withMessages([
                'roadmapItem' => 'Item roadmap tidak tersedia.',
            ]);
        }

        return DB::transaction(function () use ($roadmapItem): RoadmapItemProgress {
            $progress = RoadmapItemProgress::query()
                ->where('roadmap_item_id', $roadmapItem->getKey())
                ->lockForUpdate()
                ->first();

            $isCompleted = ! ($progress?->is_completed ?? false);
            $progress ??= new RoadmapItemProgress(['roadmap_item_id' => $roadmapItem->getKey()]);
            $progress->fill([
                'is_completed' => $isCompleted,
                'completed_at' => $isCompleted ? now() : null,
            ])->save();

            return $progress->refresh();
        });
    }
}