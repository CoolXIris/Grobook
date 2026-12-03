@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
<x-page-header
    kicker="Kelola | Ketua DLS"
    title="Kelola User"
    description="Daftarkan akun Google pegawai beserta perannya. Akun aktif otomatis saat yang bersangkutan login dengan Google.">
    <x-slot:actions>
        <a href="{{ route('users.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Daftarkan Akun</a>
    </x-slot:actions>
</x-page-header>

<div class="reveal mb-4 flex flex-wrap items-center gap-2">
    <a href="{{ route('users.index') }}" class="btn btn-sm !rounded-full {{ $roleFilter === null ? 'btn-primary' : 'btn-ghost' }}">Semua</a>
    @foreach ($roles as $role)
    <a href="{{ route('users.index', ['role' => $role->value]) }}" class="btn btn-sm !rounded-full {{ $roleFilter === $role ? 'btn-primary' : 'btn-ghost' }}">{{ $role->label() }}</a>
    @endforeach
</div>

@error('user')
<div class="reveal mb-4 flex items-center gap-2.5 rounded-lg border border-red/30 bg-red-soft px-4 py-3 text-sm font-medium text-red">
    <x-icon name="alert" class="size-4 shrink-0" /> {{ $message }}
</div>
@enderror

<div class="card reveal overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-line bg-surface">
                <th class="th !pl-5">Nama</th>
                <th class="th">Akun Google</th>
                <th class="th">Role</th>
                <th class="th">Tim</th>
                <th class="th w-36 !pr-5"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line/60">
            @forelse ($users as $user)
            <tr class="transition-colors hover:bg-surface">
                <td class="px-4 py-3 !pl-5">
                    <div class="flex items-center gap-2.5">
                        @if ($user->avatar)
                        <img src="{{ $user->avatar }}" alt="" class="size-8 shrink-0 rounded-full ring-1 ring-line-strong" referrerpolicy="no-referrer">
                        @else
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-blue-soft text-xs font-bold text-brand-deep ring-1 ring-inset ring-brand/25">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        @endif
                        <span class="font-semibold text-ink">{{ $user->name }}</span>
                        @if ($user->id === auth()->id())
                        <span class="chip bg-blue-soft text-brand-deep ring-1 ring-inset ring-brand/25">Anda</span>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-3 font-mono text-xs text-muted">{{ $user->email }}</td>
                <td class="px-4 py-3">
                    <div class="flex flex-wrap gap-1">
                        @foreach ($user->assignedRoles() as $assignedRole)
                            <span class="chip {{ $user->role === $assignedRole ? 'bg-blue-soft text-brand-deep ring-1 ring-inset ring-brand/25' : 'bg-paper text-ink ring-1 ring-inset ring-line-strong' }}">
                                {{ $assignedRole->label() }}
                            </span>
                        @endforeach
                    </div>
                </td>
                <td class="px-4 py-3 text-muted">{{ $user->team?->name ?? '—' }}</td>
                <td class="whitespace-nowrap px-4 py-3 text-right !pr-5">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-ghost btn-sm"><x-icon name="edit" class="size-3.5" /> Edit</a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun {{ $user->email }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm text-red transition hover:bg-red-soft"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-8"><x-empty-state icon="users" text="Tidak ada akun pada filter ini." /></td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($users->hasPages())
<div class="mt-4">{{ $users->links() }}</div>
@endif
@endsection