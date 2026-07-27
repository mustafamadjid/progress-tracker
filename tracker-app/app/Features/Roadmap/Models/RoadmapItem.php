<?php

namespace App\Features\Roadmap\Models;

use Database\Factories\Roadmap\RoadmapItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoadmapItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'roadmap_items';

    protected $fillable = [
        'level_id', 'title', 'slug', 'item_type', 'description',
        'content', 'position', 'estimated_minutes', 'weight', 'is_required',
    ];

    protected $casts = [
        'content' => 'array',
        'position' => 'integer',
        'estimated_minutes' => 'integer',
        'weight' => 'decimal:2',
        'is_required' => 'boolean',
    ];

    protected static function newFactory(): RoadmapItemFactory
    {
        return RoadmapItemFactory::new();
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class)->orderBy('position');
    }

    public function progress(): HasOne
    {
        return $this->hasOne(RoadmapItemProgress::class);
    }
}