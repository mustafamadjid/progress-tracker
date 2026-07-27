<div class="space-y-section">
    <header>
        <h1 class="text-2xl md:text-3xl font-bold">{{ $learningPath->title }}</h1>
        <p class="text-body mt-2 max-w-prose">{{ $learningPath->description }}</p>
    </header>

    <section class="border border-hairline p-4 rounded-sm">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-sm font-bold mb-2">[x] Progress</h2>
                <p class="text-4xl font-bold">{{ $progress->percentage }}%</p>
            </div>
            <div class="text-xs text-charcoal sm:text-right">
                <p>{{ $progress->completedItems }} / {{ $progress->totalItems }} item selesai</p>
                <p>{{ $levels->count() }} level</p>
            </div>
        </div>
        <div class="mt-4">
            <x-roadmap::progress-bar
                :percentage="$progress->percentage"
                label="Progress learning path"
                :show-fraction="true"
                :completed-items="$progress->completedItems"
                :total-items="$progress->totalItems"
            />
        </div>
    </section>

    <section>
        <h2 class="text-sm font-bold mb-2">[+] Level</h2>
        @if($levels->isEmpty())
            <p class="border border-hairline p-4 text-sm text-charcoal rounded-sm">[-] Learning path belum memiliki level.</p>
        @else
            <div class="grid gap-2 sm:grid-cols-2">
                @foreach($levels as $levelData)
                    <x-roadmap::level-card :level-data="$levelData" :learning-path="$learningPath" />
                @endforeach
            </div>
        @endif
    </section>
</div>