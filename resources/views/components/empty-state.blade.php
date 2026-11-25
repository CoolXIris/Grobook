@props(['text' => 'Belum ada data.', 'icon' => 'inbox'])

<div class="flex flex-col items-center gap-3 px-6 py-12 text-center">
    <div class="relative">
        <svg class="h-20 w-24" viewBox="0 0 96 80" fill="none" aria-hidden="true">
            <rect x="18" y="14" width="52" height="60" rx="4" transform="rotate(-6 18 14)" fill="#e3f0fa" stroke="#cfc7b4" />
            <rect x="26" y="10" width="52" height="60" rx="4" transform="rotate(3 26 10)" fill="#fbfaf6" stroke="#cfc7b4" />
            <rect x="30" y="12" width="52" height="60" rx="4" fill="#ffffff" stroke="#cfc7b4" />
            <path d="M38 26h36M38 36h36M38 46h24" stroke="#e5e0d2" stroke-width="3" stroke-linecap="round" />
            <circle cx="70" cy="58" r="12" fill="#0a6ebd" opacity="0.9" />
            <path d="M65.5 58l3 3 6-6" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M8 8h8M8 8v8M88 72h-8M88 72v-8" stroke="#cfc7b4" stroke-width="1.5" />
        </svg>
    </div>
    <p class="max-w-sm text-sm leading-relaxed text-muted">{{ $text }}</p>
    @if (trim($slot) !== '')
        <div class="mt-1">{{ $slot }}</div>
    @endif
</div>