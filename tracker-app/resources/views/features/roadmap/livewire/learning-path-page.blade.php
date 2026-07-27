<div class="space-y-section">
    <header>
        <h1 class="text-2xl font-bold">{{ $learningPath->title }}</h1>
        <p class="text-body mt-2">{{ $learningPath->description }}</p>
    </header>

    <section>
        <div class="flex gap-4 mb-6">
            <div class="flex-1 border border-hairline p-4 rounded-sm">
                <div class="text-xs text-charcoal">Overall Progress</div>
                <div class="text-xl font-bold">{{ $progress->percentage }}%</div>
            </div>
        </div>

        <div class="space-y-2">
            @foreach($levels as $level)
                <a href="{{ route('learning-paths.levels.show', [$learningPath, $level['model']]) }}" 
                   class="flex items-center justify-between border border-hairline p-4 rounded-sm no-underline text-ink hover:border-accent">
                    <div>
                        <span class="font-bold">Level {{ $level['model']->position }}:</span>
                        {{ $level['model']->title }}
                    </div>
                    <span class="text-xs">{{ $level['progress']->percentage }}%</span>
                </a>
            @endforeach
        </div>
    </section>
</div>