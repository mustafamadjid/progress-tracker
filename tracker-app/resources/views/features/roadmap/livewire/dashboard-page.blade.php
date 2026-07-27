<div class="space-y-section">
    @if($path)
        <section>
            <h1 class="text-3xl font-bold mb-2">{{ $path->title }}</h1>
            <p class="text-body">{{ $path->description }}</p>
            <div class="mt-4 flex gap-4 text-xs">
                <span>[x] Level: {{ $levels->count() }}</span>
                <span>[x] Progres: {{ $progress->percentage }}%</span>
            </div>
        </section>

        @if($nextItem)
            <section class="border border-hairline p-4 rounded-sm">
                <h2 class="text-sm font-bold mb-2">[+] Lanjutkan Belajar</h2>
                <a href="{{ route('learning-paths.levels.show', [$path, $nextItem->level]) }}" class="text-lg no-underline text-ink hover:text-accent">
                    {{ $nextItem->title }}
                </a>
            </section>
        @endif

        <section>
            <h2 class="text-sm font-bold mb-4">[+] Roadmap Level</h2>
            <div class="grid gap-4">
                @foreach($levels as $level)
                    <a href="{{ route('learning-paths.levels.show', [$path, $level['model']]) }}" 
                       class="block border border-hairline p-4 rounded-sm no-underline text-ink hover:border-accent">
                        <div class="flex justify-between items-center">
                            <span class="font-bold">{{ $level['model']->title }}</span>
                            <span class="text-xs">{{ $level['progress']->percentage }}%</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @else
        <div class="py-12 text-center text-charcoal">[-] Roadmap belum tersedia.</div>
    @endif
</div>