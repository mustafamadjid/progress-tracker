<div class="space-y-section">
    <header>
        <h1 class="text-2xl font-bold">{{ $learningPath->title }}</h1>
        <p class="text-body mt-2">{{ $learningPath->description }}</p>
    </header>

    <section class="border border-hairline p-4 rounded-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold mb-2">[x] Progress</h2>
                <p class="text-4xl font-bold">{{ $progress->percentage }}%</p>
            </div>
            <div class="text-xs text-charcoal text-right">
                <p>{{ $progress->completedItems }} / {{ $progress->totalItems }} item selesai</p>
                <p>{{ $levels->count() }} level</p>
            </div>
        </div>
        <div class="mt-4 h-2 border border-hairline rounded-sm overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress->percentage }}" aria-label="Progress learning path">
            <div class="h-full bg-ink" style="width: {{ $progress->percentage }}%"></div>
        </div>
    </section>

    <section>
        <h2 class="text-sm font-bold mb-2">[+] Level</h2>
        <div class="grid gap-2">
            @foreach($levels as $levelData)
                <a href="{{ route('learning-paths.levels.show', [$learningPath, $levelData->level]) }}"
                   class="flex items-center justify-between border border-hairline p-4 rounded-sm no-underline text-ink hover:border-accent">
                    <div class="flex-1">
                        <span class="font-bold">Level {{ $levelData->level->position }}:</span>
                        {{ $levelData->level->title }}
                        <p class="text-xs text-charcoal mt-1">{{ str_replace('_', ' ', $levelData->progress->status()->value) }}</p>
                    </div>
                    <div class="text-xs text-right">
                        <p>{{ $levelData->progress->percentage }}%</p>
                        <p class="text-charcoal">{{ $levelData->progress->completedItems }}/{{ $levelData->progress->totalItems }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</div>