@props(['events', 'revisions' => null])

@php
    $lineColors = [
        'submitted' => 'var(--color-brand)',
        'content_approved' => 'var(--color-green)',
        'revision_requested' => 'var(--color-amber)',
        'resubmitted' => 'var(--color-cyan)',
        'forwarded_to_final' => 'var(--color-violet)',
        'final_approved' => 'var(--color-green)',
    ];
@endphp

<ol class="tl">
    @foreach ($events as $event)
        @php($lineColor = $lineColors[$event->action->value] ?? 'var(--color-line-strong)')
        @php($nextEvent = $events->get($loop->index + 1))
        @php($nextLineColor = $nextEvent ? ($lineColors[$nextEvent->action->value] ?? 'var(--color-line-strong)') : $lineColor)
        <li class="reveal relative" style="--timeline-color: {{ $lineColor }}; --timeline-next-color: {{ $nextLineColor }}; --d: {{ $loop->index * 60 }}ms">
            <div class="tl-content min-w-0">
                <div class="flex flex-wrap items-baseline gap-x-2.5 gap-y-0.5">
                    <p class="text-sm font-bold text-ink">{{ $event->action->label() }}</p>
                    <p class="font-mono text-[11px] text-faint">{{ $event->created_at->format('d/m/Y H:i') }} WIB</p>
                </div>
                <p class="mt-0.5 text-sm text-muted">
                    oleh <span class="font-semibold text-ink">{{ $event->user?->name ?? 'Sistem' }}</span>
                    @if ($event->user)
                        <span class="text-xs text-faint">({{ $event->user->role->label() }})</span>
                    @endif
                </p>
                @if ($event->description)
                    <p class="note tl-note mt-2 whitespace-pre-line text-sm leading-relaxed">{{ $event->description }}</p>
                @endif
                @if (($event->metadata['revision_id'] ?? null) && $revisions?->get($event->metadata['revision_id'])?->file_path)
                    <a href="{{ route('files.revision', $event->metadata['revision_id']) }}" target="_blank"
                       class="chip mt-2 bg-amber-soft text-amber ring-1 ring-inset ring-amber/30 transition hover:bg-amber hover:text-white">
                        <x-icon name="file" class="size-3.5" /> File detail revisi (PDF)
                    </a>
                @endif
            </div>
        </li>
    @endforeach
</ol>
