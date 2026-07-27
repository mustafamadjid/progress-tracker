<div class="space-y-section">
    <header class="border-b border-hairline pb-8 space-y-4">
        <p class="text-xs text-charcoal">Level {{ $level->position }} &middot; {{ $learningPath->title }}</p>
        <div>
            <h1 class="text-2xl font-bold">{{ $level->title }}</h1>
            @if($level->description)
                <p class="text-body mt-2">{{ $level->description }}</p>
            @endif
        </div>
        <x-roadmap::progress-bar
            :percentage="$progress->percentage"
            label="Progress level"
            :show-fraction="true"
            :completed-items="$progress->completedItems"
            :total-items="$progress->totalItems"
        />
    </header>

    @if($errorMessage)
        <div class="bg-danger text-canvas p-4 rounded-sm text-sm" role="alert">{{ $errorMessage }}</div>
    @endif

    <section>
        <h2 class="font-bold mb-4">[+] Materi dan Proyek</h2>
        @if($level->roadmapItems->isEmpty())
            <p class="border border-hairline p-4 text-sm text-charcoal rounded-sm">[-] Level ini belum memiliki item pembelajaran.</p>
        @else
            <div class="space-y-2">
                @foreach($level->roadmapItems as $item)
                    <x-roadmap::roadmap-item-card :item="$item" />
                @endforeach
            </div>
        @endif
    </section>

    <section>
        <h2 class="font-bold mb-4">[+] Resource Pembelajaran</h2>
        @if($hasResources)
            <div class="space-y-4">
                @foreach($level->roadmapItems as $item)
                    @if($item->resources->isNotEmpty())
                        <div class="border border-hairline rounded-sm">
                            <p class="px-4 py-3 text-xs text-charcoal border-b border-hairline">{{ $item->title }}</p>
                            @foreach($item->resources as $resource)
                                <a href="{{ $resource->url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="block min-h-11 px-4 py-3 no-underline text-ink hover:bg-surface-soft focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="font-medium break-words">{{ $resource->title }}</p>
                                            @if($resource->provider)
                                                <p class="text-xs text-charcoal mt-1">{{ $resource->provider }}</p>
                                            @endif
                                        </div>
                                        <div class="shrink-0 text-right text-xs text-charcoal">
                                            <p>{{ $resource->resource_type }}</p>
                                            @if($resource->is_free)
                                                <p>[free]</p>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <p class="border border-hairline p-4 text-sm text-charcoal rounded-sm">[-] Resource belum tersedia untuk level ini.</p>
        @endif
    </section>
</div>