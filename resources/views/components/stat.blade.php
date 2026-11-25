@props(['label', 'value', 'icon' => 'book', 'tone' => 'brand', 'hint' => null, 'delay' => 0])

@php
    $tones = [
        'brand' => 'bg-blue-soft text-brand',
        'cyan' => 'bg-blue-soft text-cyan',
        'amber' => 'bg-amber-soft text-amber',
        'green' => 'bg-green-soft text-green',
        'violet' => 'bg-violet-soft text-violet',
        'red' => 'bg-red-soft text-red',
        'ink' => 'bg-paper text-ink',
    ];
@endphp

<div {{ $attributes->merge(['class' => 'card card-hover reveal p-5']) }} style="--d: {{ $delay }}ms">
    <div class="flex items-start justify-between gap-3">
        <p class="kicker pt-1">{{ $label }}</p>
        <span class="icon-tile {{ $tones[$tone] ?? $tones['brand'] }}">
            <x-icon :name="$icon" class="size-5" />
        </span>
    </div>
    <p class="mt-1 font-sans text-[34px] font-bold leading-none tracking-tight text-ink tabular-nums">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>
