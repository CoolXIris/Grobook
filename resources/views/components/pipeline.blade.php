@props(['counts' => [], 'current' => null])

@php
    $stages = [
        ['key' => 'konten', 'label' => 'Review Konten'],
        ['key' => 'layout', 'label' => 'Review DLS'],
        ['key' => 'akhir', 'label' => 'Pengecekan Akhir'],
        ['key' => 'terbit', 'label' => 'Terbit / Selesai'],
    ];
    $currentIndex = null;
    foreach ($stages as $i => $stage) {
        if ($stage['key'] === $current) {
            $currentIndex = $i;
        }
    }
@endphp

<div {{ $attributes->merge(['class' => 'card reveal p-5 sm:p-6']) }}>
    <div class="grid grid-cols-2 gap-x-4 gap-y-5 sm:flex sm:items-start sm:gap-0">
        @foreach ($stages as $i => $stage)
            @php
                $done = $currentIndex !== null && $i < $currentIndex;
                $active = $currentIndex === $i;
            @endphp
            <div class="flex min-w-0 flex-col items-center gap-2 sm:w-24 sm:shrink-0">
                <span @class([
                    'flex size-10 items-center justify-center rounded-full border-2 font-display text-sm font-bold transition-all',
                    'border-green bg-green text-white' => $done,
                    'border-cyan bg-blue-soft text-brand-deep animate-pulse-dot' => $active,
                    'border-line-strong bg-surface text-muted' => ! $done && ! $active,
                ])>
                    @if ($done)
                        <x-icon name="check" class="size-4" />
                    @else
                        {{ $counts[$stage['key']] ?? 0 }}
                    @endif
                </span>
                <span @class([
                    'text-center text-[11px] font-semibold leading-tight',
                    'text-green' => $done,
                    'text-brand-deep' => $active,
                    'text-muted' => ! $done && ! $active,
                ])>{{ $stage['label'] }}</span>
                <span class="chip bg-paper text-muted ring-1 ring-inset ring-line">{{ $counts[$stage['key']] ?? 0 }} naskah</span>
            </div>
            @if ($i < count($stages) - 1)
                <div @class([
                    'hidden mt-5 h-0.5 min-w-4 flex-1 rounded-full sm:block',
                    'bg-green/50' => $currentIndex !== null && $i < $currentIndex,
                    'bg-line' => $currentIndex === null || $i >= $currentIndex,
                ])></div>
            @endif
        @endforeach
    </div>
</div>
