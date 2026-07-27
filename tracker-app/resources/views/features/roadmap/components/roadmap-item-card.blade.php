@props([
    'item' => null,
    'toggleMethod' => 'toggle',
])
@php
    $completed = $item->progress?->is_completed ?? false;
@endphp
<div wire:key="roadmap-item-{{ $item->id }}" class="flex flex-col gap-3 border border-hairline p-4 rounded-sm sm:flex-row sm:items-start sm:gap-4">
    <button wire:click="{{ $toggleMethod }}({{ $item->id }})"
            wire:loading.attr="disabled"
            wire:target="{{ $toggleMethod }}({{ $item->id }})"
            aria-label="{{ $completed ? 'Tandai belum selesai' : 'Tandai selesai' }}: {{ $item->title }}"
            class="shrink-0 w-10 h-10 border flex items-center justify-center cursor-pointer disabled:opacity-50 {{ $completed ? 'bg-success border-success' : 'border-hairline' }}">
        @if($completed)
            <span class="text-canvas text-xs">x</span>
        @else
            <span class="sr-only">belum selesai</span>
        @endif
    </button>
    <div class="min-w-0 flex-1">
        <div class="font-medium break-words">{{ $item->title }}</div>
        <div class="text-xs text-charcoal capitalize">{{ str_replace('_', ' ', $item->item_type) }} &middot; bobot {{ (float) $item->weight }}</div>
        @if($item->description)
            <p class="text-xs text-body mt-1">{{ $item->description }}</p>
        @endif
        @if($item->estimated_minutes > 0)
            <p class="text-xs text-charcoal mt-1">~{{ $item->estimated_minutes }} menit</p>
        @endif
        @if($item->progress?->completed_at)
            <p class="text-xs text-charcoal mt-1">Selesai: {{ $item->progress->completed_at->format('d M Y H:i') }}</p>
        @endif
    </div>
</div>