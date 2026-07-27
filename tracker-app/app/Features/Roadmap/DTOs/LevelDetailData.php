<?php

namespace App\Features\Roadmap\DTOs;

use App\Features\Roadmap\Models\Level;

final readonly class LevelDetailData
{
    public function __construct(
        public Level $level,
        public ProgressResult $progress,
    ) {}
}
