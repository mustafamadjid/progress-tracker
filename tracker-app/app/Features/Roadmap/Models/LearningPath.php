<?php

namespace App\Features\Roadmap\Models;

use App\Features\Roadmap\Enums\LearningPathStatus;
use Database\Factories\Roadmap\LearningPathFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningPath extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'learning_paths';

    protected $fillable = [
        'title', 'slug', 'description', 'difficulty',
        'estimated_minutes', 'status', 'version', 'published_at',
    ];

    protected $casts = [
        'estimated_minutes' => 'integer',
        'version' => 'integer',
        'published_at' => 'datetime',
    ];

    protected static function newFactory(): LearningPathFactory
    {
        return LearningPathFactory::new();
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class)->orderBy('position');
    }

    public function scopePublished($query)
    {
        return $query->where('status', LearningPathStatus::Published->value);
    }
}