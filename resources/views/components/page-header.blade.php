@props(['kicker' => null, 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'reveal mb-6 flex flex-wrap items-end justify-between gap-4']) }}>
    <div class="min-w-0">
        @if ($kicker)
            <p class="kicker mb-1.5">{{ $kicker }}</p>
        @endif
        <h1 class="font-display text-2xl font-bold tracking-tight text-ink sm:text-[28px]">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">{{ $description }}</p>
        @endif
    </div>
    @php($headerActions = isset($actions) && trim((string) $actions) !== '' ? $actions : $slot)
    @if (trim((string) $headerActions) !== '')
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $headerActions }}</div>
    @endif
</div>
