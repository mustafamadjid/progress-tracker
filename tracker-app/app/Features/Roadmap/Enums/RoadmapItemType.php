<?php

namespace App\Features\Roadmap\Enums;

enum RoadmapItemType: string
{
    case Lesson = 'lesson';
    case Project = 'project';
    case Checkpoint = 'checkpoint';
    case Assessment = 'assessment';
}