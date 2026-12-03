@extends('layouts.app')

@section('title', 'Detail Publikasi')

@section('content')
@php
$stage = match ($publication->status) {
\App\Enums\PublicationStatus::Diajukan, \App\Enums\PublicationStatus::RevisiKetuaTim => 'konten',
\App\Enums\PublicationStatus::ReviewDls, \App\Enums\PublicationStatus::RevisiDls => 'layout',
\App\Enums\PublicationStatus::ReviewAkhir, \App\Enums\PublicationStatus::RevisiKetuaDls => 'akhir',
\App\Enums\PublicationStatus::Selesai => 'terbit',
};
$stageCounts = [
'konten' => $publication->status->value === 'diajukan' || $publication->status->value === 'revisi_ketua_tim' ? 1 : 0,
'layout' => in_array($publication->status->value, ['review_dls', 'revisi_dls']) ? 1 : 0,
'akhir' => in_array($publication->status->value, ['review_akhir', 'revisi_ketua_dls']) ? 1 : 0,
'terbit' => $publication->status->value === 'selesai' ? 1 : 0,
];
@endphp

<div class="reveal mb-5 flex items-center justify-between gap-3">
    <a href="{{ route('publications.index') }}" class="btn btn-ghost btn-sm"><x-icon name="arrow-left" class="size-4" /> Daftar Publikasi</a>
    <span class="font-mono text-[11px] text-faint">{{ $publication->submitted_at?->format('d/m/Y H:i') }} WIB</span>
</div>

<div class="card cropmarks reveal mb-6 p-6 sm:p-7">
    <div class="flex flex-wrap items-center gap-2">
        <x-type-chip :type="$publication->type" />
        <span class="chip bg-paper text-muted ring-1 ring-inset ring-line-strong">{{ $publication->number }}</span>
        <x-status-badge :status="$publication->status" />
    </div>
    <h1 class="mt-3 font-display text-2xl font-bold leading-snug tracking-tight text-ink sm:text-[30px]">{{ $publication->title }}</h1>
    @if ($publication->title_en)
    <p class="mt-1 font-display text-sm italic text-muted">{{ $publication->title_en }}</p>
    @endif
    <p class="mt-3 text-sm text-muted">
        oleh <span class="font-semibold text-ink">{{ $publication->user->name }}</span>
        | {{ $publication->team->name }}
        @if ($publication->team->code) <span class="font-mono text-xs">({{ $publication->team->code }})</span> @endif
    </p>
</div>

<x-pipeline :counts="$stageCounts" :current="$stage" class="mb-6" />

<div class="grid min-w-0 gap-6 lg:grid-cols-3">
    <div class="min-w-0 space-y-6 lg:col-span-2">
        <div class="card reveal overflow-hidden">
            <div class="flex items-center gap-3 border-b border-line bg-surface px-6 py-4">
                <span class="icon-tile size-8 bg-blue-soft text-brand"><x-icon name="tag" class="size-4" /></span>
                <h3 class="text-sm font-bold text-ink">Metadata Publikasi</h3>
            </div>
            <dl class="grid gap-x-8 gap-y-4 p-6 text-sm sm:grid-cols-2">
                <div>
                    <dt class="kicker !text-[10px]">Judul</dt>
                    <dd class="mt-1 font-semibold">{{ $publication->title }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Judul Inggris</dt>
                    <dd class="mt-1 font-medium">{{ $publication->title_en ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Frekuensi Terbit</dt>
                    <dd class="mt-1 font-medium">{{ $publication->frequency->label() }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Bahasa</dt>
                    <dd class="mt-1 font-medium">{{ $publication->language->label() }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">{{ $publication->type === \App\Enums\PublicationType::Arc ? 'Jadwal Rilis' : 'Estimasi Rilis' }}</dt>
                    <dd class="mt-1 font-mono font-medium">{{ $publication->release_date->format('m/d/Y') }}</dd>
                </div>
                @if ($publication->type === \App\Enums\PublicationType::NonArc)
                <div>
                    <dt class="kicker !text-[10px]">Tahun Terbit</dt>
                    <dd class="mt-1 font-mono font-medium">{{ $publication->year }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Halaman Romawi</dt>
                    <dd class="mt-1 font-medium">{{ \App\Support\RomanNumeral::fromInt($publication->pages_romawi) ?: $publication->pages_romawi }} <span class="font-mono text-xs text-muted">({{ $publication->pages_romawi }})</span></dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Halaman Arab</dt>
                    <dd class="mt-1 font-mono font-medium">{{ $publication->pages_arabic }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Kerjasama Instansi Luar</dt>
                    <dd class="mt-1 font-medium">{{ $publication->has_cooperation ? 'Ya' : 'Tidak' }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Diterbitkan untuk</dt>
                    <dd class="mt-1 font-medium">{{ $publication->published_for?->label() }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Pembuat Cover</dt>
                    <dd class="mt-1 font-medium">{{ $publication->cover_maker?->label() }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Orientasi</dt>
                    <dd class="mt-1 font-medium">{{ $publication->orientation?->label() }}</dd>
                </div>
                <div>
                    <dt class="kicker !text-[10px]">Ukuran Kertas</dt>
                    <dd class="mt-1 font-medium">{{ \App\Http\Requests\StorePublicationRequest::PAPER_SIZES[$publication->paper_size] ?? $publication->paper_size }}</dd>
                </div>
                @endif
            </dl>
        </div>

        <div class="card reveal overflow-hidden" style="--d: 60ms">
            <div class="flex items-center gap-3 border-b border-line bg-surface px-6 py-4">
                <span class="icon-tile size-8 bg-violet-soft text-violet"><x-icon name="file" class="size-4" /></span>
                <h3 class="text-sm font-bold text-ink">File Naskah</h3>
            </div>
            <div class="p-6">
                @if ($publication->latestFile)
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-brand/25 bg-blue-soft px-4 py-3.5">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="icon-tile bg-brand text-white"><x-icon name="file" class="size-5" /></span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-brand-deep">Versi terbaru (v{{ $publication->latestFile->version }})</p>
                            <p class="truncate text-xs text-muted">{{ $publication->latestFile->original_name }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('files.publication', $publication->latestFile) }}" target="_blank" class="btn btn-primary btn-sm"><x-icon name="eye" class="size-3.5" /> Lihat PDF</a>
                        <a href="{{ $publication->latestFile->drive_link }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm"><x-icon name="drive" class="size-3.5" /> Drive</a>
                    </div>
                </div>
                @endif
                <div class="max-w-full overflow-x-auto">
                <table class="w-full min-w-[560px] text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="th !px-0">Versi</th>
                            <th class="th">File</th>
                            <th class="th">Diunggah oleh</th>
                            <th class="th">Tanggal</th>
                            <th class="th">Drive</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/70">
                        @foreach ($publication->files->reverse() as $file)
                        <tr class="transition-colors hover:bg-surface">
                            <td class="py-2.5 pr-4"><span class="chip bg-paper text-muted ring-1 ring-inset ring-line">v{{ $file->version }}</span></td>
                            <td class="py-2.5 pr-4"><a href="{{ route('files.publication', $file) }}" target="_blank" class="link">{{ $file->original_name }}</a></td>
                            <td class="py-2.5 pr-4 text-muted">{{ $file->uploader?->name ?? '-' }}</td>
                            <td class="whitespace-nowrap py-2.5 pr-4 font-mono text-xs text-muted">{{ $file->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-2.5"><a href="{{ $file->drive_link }}" target="_blank" rel="noopener" class="link text-xs">Buka</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        @if ($publication->qualityCards->isNotEmpty())
        <div class="card reveal overflow-hidden" style="--d: 100ms">
            <div class="flex items-center gap-3 border-b border-line bg-surface px-6 py-4">
                <span class="icon-tile size-8 bg-green-soft text-green"><x-icon name="badge-check" class="size-4" /></span>
                <h3 class="text-sm font-bold text-ink">Kartu Kendali Kualitas</h3>
            </div>
            <div class="space-y-3 p-6">
                @foreach ($publication->qualityCards->reverse() as $card)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-line bg-surface px-4 py-3 text-sm">
                    <div class="flex items-center gap-3">
                        <x-icon name="check-circle" class="size-5 text-green" />
                        <div>
                            <p class="font-semibold">Diisi oleh {{ $card->ketuaTim->name }}</p>
                            <p class="font-mono text-[11px] text-faint">{{ $card->approved_at->format('d/m/Y H:i') }} WIB</p>
                        </div>
                    </div>
                    @if ($card->pdf_path)
                    <a href="{{ route('files.quality-card', $card) }}" target="_blank" class="btn btn-ghost btn-sm"><x-icon name="file" class="size-3.5" /> Lihat PDF</a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if ($publication->revisions->isNotEmpty())
        <div class="card reveal overflow-hidden" style="--d: 140ms">
            <div class="flex items-center gap-3 border-b border-line bg-surface px-6 py-4">
                <span class="icon-tile size-8 bg-amber-soft text-amber"><x-icon name="refresh" class="size-4" /></span>
                <h3 class="text-sm font-bold text-ink">Riwayat Revisi</h3>
            </div>
            <div class="space-y-3 p-6">
                @foreach ($publication->revisions->reverse() as $revision)
                <div class="rounded-lg border px-4 py-3.5 text-sm {{ $revision->resolved_at ? 'border-line bg-surface' : 'border-amber/30 bg-amber-soft' }}">
                    <div class="flex min-w-0 flex-wrap items-center justify-between gap-2">
                        <p class="min-w-0 break-words font-bold">{{ $revision->stage->label() }} &middot; {{ $revision->requester->name }}</p>
                        <div class="flex min-w-0 flex-wrap items-center gap-2 text-xs">
                            <span class="font-mono text-faint">{{ $revision->created_at->format('d/m/Y H:i') }}</span>
                            @if ($revision->resolved_at)
                            <span class="badge-done">Sudah diperbaiki</span>
                            @else
                            <span class="badge-revisi">Menunggu perbaikan</span>
                            @endif
                        </div>
                    </div>
                    <p class="mt-2 whitespace-pre-line leading-relaxed text-muted">{{ $revision->comment }}</p>
                    @if ($revision->file_path)
                    <a href="{{ route('files.revision', $revision) }}" target="_blank" class="chip mt-2 bg-amber text-white transition hover:bg-[#96590a]"><x-icon name="file" class="size-3.5" /> File detail revisi (PDF)</a>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="min-w-0 space-y-6">
        @can('update', $publication)
        <div class="reveal rounded-xl border border-amber/30 bg-amber-soft p-5 shadow-card">
            <div class="flex items-center gap-2.5">
                <x-icon name="alert" class="size-5 text-amber" />
                <h3 class="text-sm font-bold text-amber">Naskah perlu diperbaiki</h3>
            </div>
            <p class="mt-2 text-sm leading-relaxed text-amber/90">Perbaiki metadata/file sesuai catatan revisi, lalu ajukan ulang.</p>
            <a href="{{ route('publications.edit', $publication) }}" class="btn btn-amber mt-4 w-full"><x-icon name="edit" class="size-4" /> Perbaiki Naskah</a>
        </div>
        @endcan

        @can('reviewContent', $publication)
        <div class="reveal rounded-xl border border-brand/25 bg-blue-soft p-5 shadow-card">
            <div class="flex items-center gap-2.5">
                <x-icon name="clipboard" class="size-5 text-brand" />
                <h3 class="text-sm font-bold text-brand-deep">Pemeriksaan Konten</h3>
            </div>
            <p class="mt-2 text-sm leading-relaxed text-brand-deep/80">Periksa isi naskah, lalu isi kartu kendali kualitas untuk menyetujui.</p>
            <a href="{{ route('quality-cards.create', $publication) }}" class="btn btn-primary mt-4 w-full"><x-icon name="check-circle" class="size-4" /> Isi Kartu Kendali &amp; Approve</a>
            <details class="group mt-3">
                <summary class="flex cursor-pointer items-center gap-1.5 text-sm font-semibold text-red transition hover:text-[#a32626]">
                    <x-icon name="chevron-down" class="size-4 transition-transform group-open:rotate-180" /> Minta Revisi
                </summary>
                <form method="POST" action="{{ route('revisions.store', $publication) }}" class="mt-3 space-y-2.5">
                    @csrf
                    <textarea name="comment" rows="3" class="input" placeholder="Catatan perbaikan konten..." required></textarea>
                    <button type="submit" class="btn btn-danger w-full btn-sm"><x-icon name="send" class="size-3.5" /> Kirim Catatan Revisi</button>
                </form>
            </details>
        </div>
        @endcan

        @can('reviewDls', $publication)
        <div class="reveal rounded-xl border border-violet/25 bg-violet-soft p-5 shadow-card">
            <div class="flex items-center gap-2.5">
                <x-icon name="layout" class="size-5 text-violet" />
                <h3 class="text-sm font-bold text-violet">Review Layout &amp; Non-Konten</h3>
            </div>
            <form method="POST" action="{{ route('reviews.dls.forward', $publication) }}" class="mt-4" onsubmit="return confirm('Teruskan naskah ini ke Ketua DLS untuk pengecekan akhir?')">
                @csrf
                <button type="submit" class="btn btn-primary w-full"><x-icon name="send" class="size-4" /> Teruskan ke Ketua DLS</button>
            </form>
            <details class="group mt-3" open>
                <summary class="flex cursor-pointer items-center gap-1.5 text-sm font-semibold text-red transition hover:text-[#a32626]">
                    <x-icon name="chevron-down" class="size-4 transition-transform group-open:rotate-180" /> Ajukan Revisi
                </summary>
                <form method="POST" action="{{ route('revisions.store', $publication) }}" enctype="multipart/form-data" class="mt-3 space-y-2.5">
                    @csrf
                    <textarea name="comment" rows="3" class="input" placeholder="Komentar revisi layout/non-konten..." required></textarea>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold text-ink">File detail revisi (PDF, wajib)</label>
                        <x-dropzone name="file" required max="30 MB" />
                    </div>
                    <button type="submit" class="btn btn-danger w-full btn-sm"><x-icon name="refresh" class="size-3.5" /> Kembalikan untuk Revisi</button>
                </form>
            </details>
        </div>
        @endcan

        @can('reviewFinal', $publication)
        <div class="reveal rounded-xl border border-green/25 bg-green-soft p-5 shadow-card">
            <div class="flex items-center gap-2.5">
                <x-icon name="badge-check" class="size-5 text-green" />
                <h3 class="text-sm font-bold text-green">Pengecekan Akhir</h3>
            </div>
            <form method="POST" action="{{ route('reviews.final.approve', $publication) }}" class="mt-4" onsubmit="return confirm('Setujui publikasi ini? Status akan menjadi Selesai.')">
                @csrf
                <button type="submit" class="btn btn-success w-full"><x-icon name="check" class="size-4" /> Setujui Publikasi</button>
            </form>
            <details class="group mt-3">
                <summary class="flex cursor-pointer items-center gap-1.5 text-sm font-semibold text-red transition hover:text-[#a32626]">
                    <x-icon name="chevron-down" class="size-4 transition-transform group-open:rotate-180" /> Minta Revisi
                </summary>
                <form method="POST" action="{{ route('revisions.store', $publication) }}" class="mt-3 space-y-2.5">
                    @csrf
                    <textarea name="comment" rows="3" class="input" placeholder="Catatan perbaikan akhir..." required></textarea>
                    <button type="submit" class="btn btn-danger w-full btn-sm"><x-icon name="send" class="size-3.5" /> Kirim Catatan Revisi</button>
                </form>
            </details>
        </div>
        @endcan

        @can('downloadDocuments', $publication)
        <div class="reveal rounded-xl border border-green/25 bg-green-soft p-5 shadow-card">
            <div class="flex items-center gap-2.5">
                <x-icon name="archive" class="size-5 text-green" />
                <h3 class="text-sm font-bold text-green">Dokumen Final</h3>
            </div>
            <p class="mt-2 text-sm leading-relaxed text-green/90">Naskah selesai. Unduh dokumen untuk diunggah ke portal publikasi pusat.</p>
            <a href="{{ route('documents.download', $publication) }}" class="btn btn-success mt-4 w-full"><x-icon name="download" class="size-4" /> Unduh Semua Dokumen (ZIP)</a>
            <div class="mt-3 space-y-1.5 text-sm">
                @if ($publication->latestFile)
                <a href="{{ route('files.publication', $publication->latestFile) }}" target="_blank" class="link flex items-center gap-1.5 text-green"><x-icon name="file" class="size-3.5" /> Softcopy naskah final (PDF)</a>
                @endif
                @if ($publication->latestQualityCard?->pdf_path)
                <a href="{{ route('files.quality-card', $publication->latestQualityCard) }}" target="_blank" class="link flex items-center gap-1.5 text-green"><x-icon name="badge-check" class="size-3.5" /> Kartu kendali (PDF)</a>
                @endif
            </div>
        </div>
        @endcan

        <div class="card reveal p-6" style="--d: 120ms">
            <div class="mb-5 flex items-center gap-2.5">
                <span class="icon-tile size-8 bg-paper text-ink"><x-icon name="history" class="size-4" /></span>
                <h3 class="text-sm font-bold text-ink">Timeline Proses</h3>
            </div>
            <x-timeline :events="$publication->timelineEvents" :revisions="$publication->revisions->keyBy('id')" />
        </div>
    </div>
</div>
@endsection
