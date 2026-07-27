<div class="space-y-section">
    @if($dashboard)
        <section>
            <p class="text-xs text-charcoal mb-2">[+] roadmap aktif</p>
            <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $dashboard->learningPath->title }}</h1>
            <p class="text-body max-w-prose">{{ $dashboard->learningPath->description }}</p>
        </section>

        <div wire:loading.delay role="status" aria-live="polite" class="mb-4">
            <div class="h-4 w-40 bg-surface-soft rounded-sm animate-pulse"></div>
        </div>

        @if($dashboard->hasLearningItems())
            <section class="border border-hairline p-4 rounded-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h2 class="text-sm font-bold mb-2">[x] Overall Progress</h2>
                        <p class="text-4xl font-bold">{{ $dashboard->overallProgress->percentage }}%</p>
                    </div>
                    <div class="text-xs text-charcoal sm:text-right">
                        <p>{{ $dashboard->overallProgress->completedItems }} / {{ $dashboard->overallProgress->totalItems }} item wajib selesai</p>
                        <p>{{ $dashboard->completedLevels }} / {{ $dashboard->totalLevels }} level selesai</p>
                    </div>
                </div>
                <div class="mt-4">
                    <x-roadmap::progress-bar
                        :percentage="$dashboard->overallProgress->percentage"
                        label="Progress keseluruhan"
                        :show-fraction="true"
                        :completed-items="$dashboard->overallProgress->completedItems"
                        :total-items="$dashboard->overallProgress->totalItems"
                    />
                </div>
            </section>

            @if($dashboard->isAllCompleted())
                <section class="border border-success p-4 rounded-sm text-ink bg-canvas">
                    <h2 class="text-sm font-bold mb-2">[x] Roadmap selesai</h2>
                    <p class="text-body">Semua item wajib sudah selesai. Pertimbangkan eksplorasi item opsional atau mulai learning path baru.</p>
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
        @else
            <section class="border border-hairline p-4 rounded-sm">
                <h2 class="text-sm font-bold mb-2">[x] Progress</h2>
                <p class="text-body">Roadmap belum memiliki item wajib. Tambahkan level dan item melalui seeder untuk mulai melacak progress.</p>
            </section>
        @endif

        <section>
            <h2 class="text-sm font-bold mb-4">[+] Roadmap Level</h2>
            @if(empty($dashboard->levels))
                <p class="border border-hairline p-4 text-sm text-charcoal rounded-sm">[-] Roadmap belum memiliki level.</p>
            @else
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach($dashboard->levels as $levelData)
                        <x-roadmap::level-card :level-data="$levelData" :learning-path="$dashboard->learningPath" />
                    @endforeach
                </div>
            @endif
        </section>
    @else
        <div class="max-w-prose mx-auto text-center py-16 px-4">
            <h2 class="text-xl font-bold mb-2">[-] Belum ada roadmap aktif</h2>
            <p class="text-body">Aplikasi belum memiliki learning path yang dipublikasikan. Jalankan seeder DevOps untuk membuat roadmap pertama.</p>
            <pre class="mt-6 text-left text-xs border border-hairline p-3 inline-block bg-surface-soft rounded-sm"><code>php artisan db:seed --class=Database\\Seeders\\DevOps\\DevOpsLearningPathSeeder</code></pre>
        </div>
    @endif
</div>