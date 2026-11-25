@extends('layouts.app')

@section('title', 'Anggota Tim')

@section('content')
<x-page-header
    kicker="Tugas Saya | Ketua Tim"
    title="Anggota Tim"
    description="Daftarkan akun Google tim pembuat naskah agar mereka dapat mengajukan publikasi melalui tim Anda." />

<div class="grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
        <div class="card reveal overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-surface px-5 py-4">
                <div class="flex items-center gap-3">
                    <span class="icon-tile bg-blue-soft text-brand"><x-icon name="users" class="size-5" /></span>
                    <div>
                        <h2 class="text-sm font-bold text-ink">{{ $team->name }} @if ($team->code)<span class="ml-1 font-mono text-xs font-medium text-faint">({{ $team->code }})</span>@endif</h2>
                        <p class="text-xs text-muted">Ketua tim: {{ $team->ketuaTim?->name }} ({{ $team->ketuaTim?->email }})</p>
                    </div>
                </div>
                <span class="chip bg-paper font-mono text-xs text-muted ring-1 ring-inset ring-line">{{ $team->members->count() }} anggota</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="th !pl-5">Nama</th>
                            <th class="th">Akun Google</th>
                            <th class="th w-32 !pr-5"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/60">
                        @forelse ($team->members as $member)
                        <tr class="transition-colors hover:bg-surface">
                            <td class="px-4 py-3 !pl-5">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-blue-soft text-xs font-bold text-brand-deep ring-1 ring-inset ring-brand/25">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                                    <span class="font-semibold text-ink">{{ $member->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-muted">{{ $member->email }}</td>
                            <td class="px-4 py-3 text-right !pr-5">
                                <form action="{{ route('team-members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Keluarkan {{ $member->name }} dari tim?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-red transition hover:bg-red-soft"><x-icon name="x" class="size-3.5" /> Keluarkan</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8"><x-empty-state icon="users" text="Belum ada anggota. Daftarkan akun Google tim pembuat naskah melalui form di samping." /></td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="card reveal p-6" style="--d: 80ms">
            <div class="mb-4 flex items-center gap-2.5">
                <span class="icon-tile size-8 bg-green-soft text-green"><x-icon name="plus" class="size-4" /></span>
                <h2 class="text-sm font-bold text-ink">Daftarkan Anggota</h2>
            </div>
            <p class="mb-4 text-xs leading-relaxed text-muted">Masukkan akun Google (email) tim pembuat naskah. Jika belum terdaftar, akun dibuat dengan role Tim Pembuat Naskah dan aktif saat yang bersangkutan login dengan Google.</p>
            <form action="{{ route('team-members.store') }}" method="POST" class="space-y-3">
                @csrf
                <x-field name="email" label="Akun Google (email)" required>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="255" class="input" placeholder="nama@gmail.com" required>
                </x-field>
                <button type="submit" class="btn btn-primary w-full"><x-icon name="plus" class="size-4" /> Daftarkan ke Tim</button>
            </form>
        </div>
    </div>
</div>
@endsection