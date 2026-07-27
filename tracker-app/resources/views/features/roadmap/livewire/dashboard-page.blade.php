<div class="space-y-section">
    @if($dashboard)
        <section>
            <p class="text-xs text-charcoal mb-2">[+] roadmap aktif</p>
            <h1 class="text-3xl font-bold mb-2">{{ $dashboard->learningPath->title }}</h1>
            <p class="text-body">{{ $dashboard->learningPath->description }}</p>
        </section>

        <section class="border border-hairline p-4 rounded-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-sm font-bold mb-2">[x] Overall Progress</h2>
                    <p class="text-4xl font-bold">{{ $dashboard->overallProgress->percentage }}%</p>
                </div>
                <div class="text-xs text-charcoal text-right">
                    <p>{{ $dashboard->overallProgress->completedItems }} / {{ $dashboard->overallProgress->totalItems }} item wajib selesai</p>
                    <p>{{ $dashboard->completedLevels }} / {{ $dashboard->totalLevels }} level selesai</p>
                </div>
            </div>
            <div class="mt-4 h-2 border border-hairline rounded-sm overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $dashboard->overallProgress->percentage }}" aria-label="Progress keseluruhan">
                <div class="h-full bg-ink" style="width: {{ $dashboard->overallProgress->percentage }}%"></div>
            </div>
        </section>

        @if($dashboard->isAllCompleted())
            <section class="border border-hairline p-4 rounded-sm">
                <h2 class="text-sm font-bold mb-2">[x] Roadmap selesai</h2>
                <p class="text-body">Semua item wajib sudah selesai.</p>
            </section>
        @else
            <section class="grid gap-4 md:grid-cols-2">
                <div class="border border-hairline p-4 rounded-sm">
                    <h2 class="text-sm font-bold mb-2">[+] Level berjalan</h2>
                    @if($dashboard->currentLevel)
                        <a href="{{ route('learning-paths.levels.show', [$dashboard->learningPath, $dashboard->currentLevel->level]) }}" class="text-lg no-underline text-ink hover:text-accent">
                            {{ $dashboard->currentLevel->level->title }}
                        </a>
                        <p class="text-xs text-charcoal mt-2">{{ $dashboard->currentLevel->progress->percentage }}% selesai</p>
                    @elseif($dashboard->nextLevel)
                        <a href="{{ route('learning-paths.levels.show', [$dashboard->learningPath, $dashboard->nextLevel->level]) }}" class="text-lg no-underline text-ink hover:text-accent">
                            {{ $dashboard->nextLevel->level->title }}
                        </a>
                        <p class="text-xs text-charcoal mt-2">Belum dimulai</p>
                    @else
                        <p class="text-body">Belum ada level.</p>
                    @endif
                </div>

                <div class="border border-hairline p-4 rounded-sm">
                    <h2 class="text-sm font-bold mb-2">[+] Lanjutkan Belajar</h2>
                    @if($dashboard->nextItem)
                        <a href="{{ route('learning-paths.levels.show', [$dashboard->learningPath, $dashboard->nextItem->level]) }}" class="text-lg no-underline text-ink hover:text-accent">
                            {{ $dashboard->nextItem->title }}
                        </a>
                        <p class="text-xs text-charcoal mt-2">Item wajib pertama yang belum selesai.</p>
                    @else
                        <p class="text-body">Tidak ada item berikutnya.</p>
                    @endif
                </div>
            </section>
        @endif

        <section>
            <h2 class="text-sm font-bold mb-4">[+] Roadmap Level</h2>
            <div class="grid gap-2">
                @foreach($dashboard->levels as $levelData)
                    <a href="{{ route('learning-paths.levels.show', [$dashboard->learningPath, $levelData->level]) }}"
                       class="block border border-hairline p-4 rounded-sm no-underline text-ink hover:border-accent">
                        <div class="flex justify-between gap-4">
                            <div>
                                <span class="font-bold">Level {{ $levelData->level->position }}</span>
                                <span>{{ $levelData->level->title }}</span>
                                <p class="text-xs text-charcoal mt-1">{{ str_replace('_', ' ', $levelData->progress->status()->value) }}</p>
                            </div>
                            <div class="text-xs text-right">
                                <p>{{ $levelData->progress->percentage }}%</p>
                                <p class="text-charcoal">{{ $levelData->progress->completedItems }}/{{ $levelData->progress->totalItems }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @else
        <div class="py-12 text-center text-charcoal">[-] Roadmap belum tersedia.</div>
    @endif
</div>