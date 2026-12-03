@extends('layouts.app')

@section('title', 'Unduh Dokumen Final')

@section('content')
<x-page-header
    kicker="Tugas Saya | Petugas DLS"
    title="Unduh Dokumen Final"
    description="Publikasi yang telah disetujui Ketua DLS (status Selesai). Unduh paket berisi naskah final (PDF) dan kartu kendali kualitas (PDF) untuk diunggah ke portal publikasi pusat.">
    <x-slot:actions>
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" />
            <input type="search" placeholder="Cari judul atau pembuat..." class="input !w-60 !pl-9" data-table-search data-target="#docs-table" data-count="#docs-search-count">
        </div>
    </x-slot:actions>
</x-page-header>

<div class="reveal mb-3 flex items-center gap-2">
    <span class="badge-done">{{ $publications->total() }} selesai</span>
    <span id="docs-search-count" class="font-mono text-xs text-faint"></span>
</div>

<div class="card reveal overflow-x-auto">
    <table id="docs-table" class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-line bg-surface">
                <th class="th !pl-5">Judul</th>
                <th class="th">Tipe</th>
                <th class="th">Pembuat / Tim</th>
                <th class="th">Selesai Pada</th>
                <th class="th w-56 !pr-5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line/60">
            @forelse ($publications as $publication)
            <tr class="transition-colors hover:bg-surface" data-search="{{ mb_strtolower($publication->title.' '.$publication->number.' '.$publication->user->name.' '.$publication->team->name) }}">
                <td class="max-w-md px-4 py-3 !pl-5">
                    <p class="font-semibold text-ink">{{ $publication->title }}</p>
                    <p class="mt-0.5 font-mono text-[11px] text-faint">{{ $publication->number }}</p>
                </td>
                <td class="px-4 py-3"><x-type-chip :type="$publication->type" /></td>
                <td class="px-4 py-3">
                    <p class="font-medium">{{ $publication->user->name }}</p>
                    <p class="text-xs text-muted">{{ $publication->team->name }}</p>
                </td>
                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-muted">{{ $publication->completed_at?->format('d/m/Y H:i') }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right !pr-5">
                    <div class="flex justify-end gap-1.5">
                        <a href="{{ route('publications.show', $publication) }}" class="btn btn-ghost btn-sm"><x-icon name="eye" class="size-3.5" /> Detail</a>
                        <a href="{{ route('documents.download', $publication) }}" class="btn btn-success btn-sm"><x-icon name="download" class="size-3.5" /> Unduh ZIP</a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8"><x-empty-state icon="archive" text="Belum ada publikasi berstatus Selesai." /></td>
            </tr>
            @endforelse
            <tr data-search-empty class="hidden">
                <td colspan="5" class="px-5 py-8"><x-empty-state icon="search" text="Tidak ada publikasi yang cocok dengan pencarian." /></td>
            </tr>
        </tbody>
    </table>
</div>

@if ($publications->hasPages())
<div class="mt-4">{{ $publications->links() }}</div>
@endif
@endsection