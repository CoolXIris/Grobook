@extends('layouts.app')

@section('title', 'Daftar Publikasi ARC')

@section('content')
<x-page-header
    kicker="Kelola | Petugas DLS"
    title="Daftar Publikasi ARC"
    description="Master judul publikasi ARC. Judul pada form pengajuan ARC diambil dari daftar ini. Judul yang nonaktif tidak bisa dipilih pada pengajuan baru.">
    <x-slot:actions>
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" />
            <input type="search" placeholder="Cari judul atau tim..." class="input !w-60 !pl-9" data-table-search data-target="#arc-table" data-count="#arc-search-count">
        </div>
        <a href="{{ route('arc-publications.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Tambah Judul</a>
    </x-slot:actions>
</x-page-header>

<div class="reveal mb-3 flex items-center gap-2">
    <span class="badge-arc">{{ $arcPublications->total() }} judul</span>
    <span id="arc-search-count" class="font-mono text-xs text-faint"></span>
</div>

<div class="card reveal overflow-x-auto">
    <table id="arc-table" class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-line bg-surface">
                <th class="th !pl-5">Judul (Indonesia)</th>
                <th class="th">Judul (Inggris)</th>
                <th class="th">Tim</th>
                <th class="th w-28">Status</th>
                <th class="th w-36 !pr-5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line/60">
            @forelse ($arcPublications as $arc)
            <tr class="transition-colors hover:bg-surface {{ $arc->is_active ? '' : 'opacity-55' }}" data-search="{{ mb_strtolower($arc->title.' '.$arc->title_en.' '.($arc->team?->name ?? '')) }}">
                <td class="px-4 py-3 font-semibold text-ink !pl-5">{{ $arc->title }}</td>
                <td class="px-4 py-3 italic text-muted">{{ $arc->title_en }}</td>
                <td class="px-4 py-3">
                    @if ($arc->team)
                    <span class="chip bg-paper text-muted ring-1 ring-inset ring-line">{{ $arc->team->name }}</span>
                    @else
                    <span class="font-mono text-xs text-faint">&mdash;</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    <span class="{{ $arc->is_active ? 'badge-on' : 'badge-off' }}">{{ $arc->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-right !pr-5">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('arc-publications.edit', $arc) }}" class="btn btn-ghost btn-sm"><x-icon name="edit" class="size-3.5" /> Edit</a>
                        <form action="{{ route('arc-publications.destroy', $arc) }}" method="POST" class="inline" onsubmit="return confirm('Hapus judul ARC ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm text-red transition hover:bg-red-soft"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8"><x-empty-state text="Belum ada judul publikasi ARC. Tambahkan judul sesuai daftar resmi." /></td>
            </tr>
            @endforelse
            <tr data-search-empty class="hidden">
                <td colspan="5" class="px-5 py-8"><x-empty-state icon="search" text="Tidak ada judul yang cocok dengan pencarian." /></td>
            </tr>
        </tbody>
    </table>
</div>

@if ($arcPublications->hasPages())
<div class="mt-4">{{ $arcPublications->links() }}</div>
@endif
@endsection