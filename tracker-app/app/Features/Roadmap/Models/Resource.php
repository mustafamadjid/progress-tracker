<?php

namespace App\Features\Roadmap\Models;

use Database\Factories\Roadmap\ResourceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resource extends Model
{
    use HasFactory;

    protected $table = 'resources';

    protected $fillable = [
        'roadmap_item_id', 'title', 'url', 'provider', 'resource_type',
        'language', 'is_free', 'duration_minutes', 'description', 'position',
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'duration_minutes' => 'integer',
        'position' => 'integer',
    ];

    protected static function newFactory(): ResourceFactory
    {
        return ResourceFactory::new();
    }

    public function roadmapItem(): BelongsTo
    {
        return $this->belongsTo(RoadmapItem::class);
    }
}
