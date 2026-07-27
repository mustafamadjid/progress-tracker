<div class="space-y-section">
    <header class="border-b border-hairline pb-8">
        <h1 class="text-2xl font-bold">{{ $level->title }}</h1>
        <p class="text-body mt-2">{{ $level->description }}</p>
    </header>

    @if($errorMessage)
        <div class="bg-danger text-canvas p-4 rounded-sm text-sm">{{ $errorMessage }}</div>
    @endif

    <section>
        <h2 class="font-bold mb-4">[+] Materi dan Proyek</h2>
        <div class="space-y-2">
            @foreach($level->roadmapItems as $item)
                <div class="flex items-center gap-4 border border-hairline p-4 rounded-sm">
                    <button wire:click="toggle({{ $item->id }})"
                            wire:loading.attr="disabled"
                            wire:target="toggle({{ $item->id }})"
                            aria-label="Ubah status {{ $item->title }}"
                            class="w-10 h-10 border flex items-center justify-center cursor-pointer disabled:opacity-50 {{ $item->progress?->is_completed ? 'bg-success border-success' : 'border-hairline' }}">
                        @if($item->progress?->is_completed) <span class="text-canvas text-xs">x</span> @endif
                    </button>
                    <div class="flex-1">
                        <div class="font-medium">{{ $item->title }}</div>
                        <div class="text-xs text-charcoal capitalize">{{ $item->item_type }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>