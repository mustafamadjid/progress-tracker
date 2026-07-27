@props([
    'percentage' => 0,
    'label' => '',
    'showFraction' => false,
    'completedItems' => 0,
    'totalItems' => 0,
])
@php
    $bounded = max(0, min(100, (int) $percentage));
@endphp
<div class="w-full">
    @if($label)
        <div class="flex justify-between mb-1 text-xs">
            <span class="text-charcoal">{{ $label }}</span>
            @if($showFraction)
                <span class="text-charcoal">{{ $completedItems }}/{{ $totalItems }}</span>
            @endif
        </div>
    @endif
    <div class="h-2 border border-hairline rounded-sm overflow-hidden"
         role="progressbar"
         aria-valuenow="{{ $bounded }}"
         aria-valuemin="0"
         aria-valuemax="100"
         aria-label="{{ $label ?: 'Progress' }}">
        <div class="h-full bg-ink transition-all duration-300" style="width: {{ $bounded }}%;"></div>
    </div>
    <p class="text-xs text-charcoal mt-1">{{ $bounded }}%</p>
</div>