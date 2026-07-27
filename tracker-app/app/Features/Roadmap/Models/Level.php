<?php

namespace App\Features\Roadmap\Models;

use Database\Factories\Roadmap\LevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Level extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'levels';

    protected $fillable = [
        'learning_path_id', 'title', 'slug', 'description',
        'objectives', 'position', 'estimated_minutes', 'prerequisite_level_id',
    ];

    protected $casts = [
        'objectives' => 'array',
        'position' => 'integer',
        'estimated_minutes' => 'integer',
    ];

    protected static function newFactory(): LevelFactory
    {
        return LevelFactory::new();
    }

    public function learningPath(): BelongsTo
    {
        return $this->belongsTo(LearningPath::class);
    }

    public function prerequisite(): BelongsTo
    {
        return $this->belongsTo(self::class, 'prerequisite_level_id');
    }

    public function roadmapItems(): HasMany
    {
        return $this->hasMany(RoadmapItem::class)->orderBy('position');
    }

    public function requiredItems(): HasMany
    {
        return $this->hasMany(RoadmapItem::class)->where('is_required', true)->orderBy('position');
    }
}