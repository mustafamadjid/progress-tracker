<?php

namespace App\Features\Roadmap\Enums;

enum LearningPathStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';
}