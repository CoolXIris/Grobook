@extends('layouts.app')

@section('title', 'Kartu Kendali Kualitas')

@section('content')
@php($totalItems = $sections->sum(fn ($section) => $section->activeItems->count()))

<div class="mx-auto max-w-4xl">
    <div class="reveal mb-5">
        <a href="{{ route('publications.show', $publication) }}" class="btn btn-ghost btn-sm"><x-icon name="arrow-left" class="size-4" /> Kembali ke Detail</a>
    </div>

    <div class="card cropmarks reveal mb-6 p-6 sm:p-7">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <p class="kicker">Kartu Kendali Kualitas | Tahap 02</p>
                <h1 class="mt-1.5 font-display text-xl font-bold leading-snug tracking-tight text-ink sm:text-2xl">{{ $publication->title }}</h1>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-muted">
                    <span class="chip bg-paper font-mono text-xs ring-1 ring-inset ring-line-strong">{{ $publication->number }}</span>
                    <x-type-chip :type="$publication->type" />
                    <span>{{ $publication->team->name }} oleh {{ $publication->user->name }}</span>
                </p>
                <p class="mt-1.5 font-mono text-xs text-faint">Rilis {{ $publication->release_date->format('m/d/Y') }} {{ $publication->frequency->label() }} &middot; {{ $publication->language->label() }}</p>
            </div>
            @if ($publication->latestFile)
            <a href="{{ route('files.publication', $publication->latestFile) }}" target="_blank" class="btn btn-primary"><x-icon name="eye" class="size-4" /> Lihat Naskah (PDF)</a>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('quality-cards.store', $publication) }}" class="space-y-6">
        @csrf

        <div class="reveal sticky top-[68px] z-10 rounded-xl border border-line bg-card/95 p-4 shadow-lift backdrop-blur-sm sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="icon-tile bg-green-soft text-green"><x-icon name="clipboard" class="size-5" /></span>
                    <div>
                        <p class="text-sm font-bold text-ink">Manual Pemeriksaan Mandiri Publikasi</p>
                        <p class="text-xs text-muted">Approve aktif setelah seluruh butir dicentang sesuai.</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="font-mono text-sm font-semibold text-brand"><span id="checked-count">0</span><span class="text-faint">/{{ $totalItems }}</span></span>
                    <button type="button" id="mark-all" class="btn btn-ghost btn-sm"><x-icon name="check" class="size-3.5" /> Tandai Semua Sesuai</button>
                </div>
            </div>
            <div class="meter mt-3"><span id="progress-bar" style="width: 0%"></span></div>
        </div>

        @foreach ($sections as $section)
        <div class="card reveal overflow-hidden">
            <div class="flex items-center gap-3 bg-deep px-5 py-3.5">
                <span class="font-mono text-xs font-semibold text-cyan">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3 class="text-sm font-bold tracking-wide text-white">{{ $section->name }}</h3>
            </div>
            <div class="p-5">
                @php($lastGroup = null)
                @foreach ($section->activeItems as $item)
                @if ($item->group_label && $item->group_label !== $lastGroup)
                <p class="mb-1 mt-4 rounded-md bg-paper px-3 py-1.5 text-xs font-bold italic text-muted first:mt-0">{{ $item->group_label }}</p>
                @php($lastGroup = $item->group_label)
                @endif
                <div class="border-b border-line/60 py-1 last:border-0">
                    <label class="flex cursor-pointer items-start gap-3 rounded-lg px-2 py-2.5 transition-colors hover:bg-surface">
                        <input type="checkbox"
                            name="answers[{{ $item->id }}][status]"
                            value="{{ \App\Enums\ChecklistStatus::Sesuai->value }}"
                            class="ck status-checkbox mt-0.5"
                            @checked(old("answers.{$item->id}.status") === \App\Enums\ChecklistStatus::Sesuai->value)>
                        <span class="min-w-0 flex-1 whitespace-pre-line text-sm leading-relaxed text-ink"><span class="mr-1 font-mono text-xs font-semibold text-brand">{{ $item->number }}.</span>{{ $item->content }}</span>
                    </label>
                    @error("answers.{$item->id}.status")
                    <p class="mt-1 pl-10 text-xs font-medium text-red">{{ $message }}</p>
                    @enderror
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        <div class="card reveal flex flex-wrap items-center justify-between gap-3 p-5">
            <p class="text-xs leading-relaxed text-muted">Dengan menyetujui, sistem membuat PDF kartu kendali<br class="hidden sm:block"> dan meneruskan naskah ke Petugas DLS.</p>
            <div class="flex items-center gap-3">
                <a href="{{ route('publications.show', $publication) }}" class="btn btn-ghost">Batal</a>
                <button type="submit"
                    id="approve-submit-btn"
                    disabled
                    class="btn btn-success disabled:cursor-not-allowed disabled:opacity-40 disabled:shadow-none"
                    onclick="return confirm('Setujui publikasi ini? Sistem akan membuat PDF kartu kendali dan meneruskan naskah ke Petugas DLS.')">
                    <x-icon name="badge-check" class="size-4" /> Approve Publikasi &amp; Generate Kartu Kendali
                </button>
            </div>
        </div>
    </form>

    <details class="reveal group mt-6 rounded-xl border border-red/25 bg-red-soft p-5">
        <summary class="flex cursor-pointer items-center gap-2 text-sm font-bold text-red">
            <x-icon name="chevron-down" class="size-4 transition-transform group-open:rotate-180" />
            Ada konten yang perlu diperbaiki? Minta revisi ke tim pembuat
        </summary>
        <form method="POST" action="{{ route('revisions.store', $publication) }}" class="mt-3 space-y-2.5">
            @csrf
            <textarea name="comment" rows="3" class="input" placeholder="Catatan perbaikan konten..." required></textarea>
            <button type="submit" class="btn btn-danger btn-sm"><x-icon name="send" class="size-3.5" /> Kirim Catatan Revisi</button>
        </form>
    </details>
</div>

<script>
    const checkboxes = Array.from(document.querySelectorAll('.status-checkbox'));
    const approveBtn = document.getElementById('approve-submit-btn');
    const checkedCount = document.getElementById('checked-count');
    const progressBar = document.getElementById('progress-bar');

    const syncApproveButton = () => {
        const checked = checkboxes.filter(cb => cb.checked).length;
        const allChecked = checkboxes.length > 0 && checked === checkboxes.length;
        if (approveBtn) approveBtn.disabled = !allChecked;
        if (checkedCount) checkedCount.textContent = checked;
        if (progressBar) progressBar.style.width = checkboxes.length ? `${(checked / checkboxes.length) * 100}%` : '0%';
    };

    checkboxes.forEach(cb => cb.addEventListener('change', syncApproveButton));

    document.getElementById('mark-all')?.addEventListener('click', () => {
        checkboxes.forEach(cb => cb.checked = true);
        syncApproveButton();
    });

    syncApproveButton();
</script>
@endsection