<?php

namespace App\Features\Roadmap\DTOs;

final readonly class ProgressResult
{
    public function __construct(
        public int $percentage,
        public float $completedWeight,
        public float $totalWeight,
        public int $completedItems,
        public int $totalItems,
    ) {}
}