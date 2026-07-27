@props([
    'levelData' => null,
    'learningPath' => null,
])
@php $level = $levelData->level; @endphp
<a href="{{ route('learning-paths.levels.show', [$learningPath, $level]) }}"
   class="block border border-hairline p-4 rounded-sm no-underline text-ink hover:border-accent transition-colors min-h-11">
    <div class="flex justify-between gap-4">
        <div class="min-w-0">
            <p class="font-bold">Level {{ $level->position }} &middot; {{ $level->title }}</p>
            <p class="text-xs text-charcoal mt-1 capitalize">{{ str_replace('_', ' ', $levelData->progress->status()->value) }}</p>
            @if($level->estimated_minutes > 0)
                <p class="text-xs text-charcoal mt-1">~{{ $level->estimated_minutes }} menit</p>
            @endif
        </div>
        <div class="text-xs text-right shrink-0">
            <p class="font-bold">{{ $levelData->progress->percentage }}%</p>
            <p class="text-charcoal">{{ $levelData->progress->completedItems }}/{{ $levelData->progress->totalItems }}</p>
        </div>
    </div>
</a>