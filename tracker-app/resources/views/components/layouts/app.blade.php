<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    @unless(app()->environment('testing'))
        @vite('resources/css/app.css')
    @endunless
    @livewireStyles
    <title>Roadmap Tracker</title>
</head>
<body class="font-sans antialiased text-ink bg-canvas">
    <nav class="border-b border-hairline px-4 py-3 flex items-center justify-between sm:px-6">
        <a href="{{ route('dashboard') }}" class="font-bold text-sm tracking-tight no-underline text-ink hover:opacity-70">
            [+] Roadmap Tracker
        </a>
        <div class="flex gap-4 text-xs">
            @if(isset($learningPath))
                <a href="{{ route('learning-paths.show', $learningPath) }}" class="no-underline text-body hover:text-ink">[-] Path</a>
                <a href="{{ route('dashboard') }}" class="no-underline text-body hover:text-ink">[x] Dashboard</a>
            @else
                <span class="text-charcoal">satu learner &middot; tanpa login</span>
            @endif
        </div>
    </nav>

    <main class="max-w-960 mx-auto px-4 py-8 sm:px-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>