<?php

namespace App\Features\Roadmap\DTOs;

use App\Features\Roadmap\Enums\ProgressStatus;

final readonly class ProgressResult
{
    public function __construct(
        public int $percentage,
        public float $completedWeight,
        public float $totalWeight,
        public int $completedItems,
        public int $totalItems,
    ) {}

    public function status(): ProgressStatus
    {
        return match (true) {
            $this->totalItems === 0 || $this->completedItems === 0 => ProgressStatus::NotStarted,
            $this->completedItems === $this->totalItems => ProgressStatus::Completed,
            default => ProgressStatus::InProgress,
        };
    }
}
