@extends('layouts.app')

@section('title', 'Ketua Tim & Tim Naskah')

@section('content')
<x-page-header
    kicker="Kelola | Petugas DLS"
    title="Ketua Tim &amp; Tim Naskah"
    description="Daftarkan tim beserta akun Google ketua timnya. Ketua tim kemudian dapat mendaftarkan anggota tim pembuat naskah melalui menu Anggota Tim.">
    <x-slot:actions>
        <a href="{{ route('teams.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Daftarkan Tim</a>
    </x-slot:actions>
</x-page-header>

<div class="card reveal overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-line bg-surface">
                <th class="th !pl-5">Kode</th>
                <th class="th">Nama Tim</th>
                <th class="th">Ketua Tim</th>
                <th class="th">Judul Publikasi ARC</th>
                <th class="th w-28">Anggota</th>
                <th class="th w-36 !pr-5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line/60">
            @forelse ($teams as $team)
            <tr class="transition-colors hover:bg-surface">
                <td class="px-4 py-3 !pl-5"><span class="chip bg-paper font-mono text-xs text-muted ring-1 ring-inset ring-line-strong">{{ $team->code ?? '—' }}</span></td>
                <td class="px-4 py-3 font-semibold text-ink">{{ $team->name }}</td>
                <td class="px-4 py-3">
                    <p class="font-medium">{{ $team->ketuaTim?->name ?? '—' }}</p>
                    <p class="font-mono text-[11px] text-faint">{{ $team->ketuaTim?->email }}</p>
                </td>
                <td class="px-4 py-3"><span class="badge-arc">{{ $team->arc_publications_count }} judul</span></td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center gap-1.5 font-mono text-sm font-semibold text-ink"><x-icon name="users" class="size-4 text-faint" /> {{ $team->members_count }}</span>
                </td>
                <td class="whitespace-nowrap px-4 py-3 text-right !pr-5">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('teams.edit', $team) }}" class="btn btn-ghost btn-sm"><x-icon name="edit" class="size-3.5" /> Edit</a>
                        <form action="{{ route('teams.destroy', $team) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tim {{ $team->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm text-red transition hover:bg-red-soft"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-8"><x-empty-state icon="users" text="Belum ada tim terdaftar." /></td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($teams->hasPages())
<div class="mt-4">{{ $teams->links() }}</div>
@endif
@endsection