@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $role = auth()->user()->role;
        $meta = match ($role) {
            \App\Enums\Role::TimNaskah => [
                'desc' => 'Pantau pengajuan Anda, perbaiki naskah yang direvisi, dan unduh dokumen final yang telah selesai.',
                'stats' => [['book', 'brand'], ['refresh', 'cyan'], ['alert', 'amber'], ['check-circle', 'green']],
            ],
            \App\Enums\Role::KetuaTim => [
                'desc' => 'Periksa konten naskah anggota tim Anda, isi kartu kendali kualitas, dan kelola keanggotaan tim.',
                'stats' => [['clipboard', 'brand'], ['users', 'violet'], ['book', 'ink'], ['check-circle', 'green']],
            ],
            \App\Enums\Role::PetugasDls => [
                'desc' => 'Review layout & non-konten, teruskan naskah ke ketua DLS, dan kelola master ARC serta butir kartu kendali.',
                'stats' => [['layout', 'brand'], ['send', 'violet'], ['download', 'green'], ['books', 'ink']],
            ],
            \App\Enums\Role::KetuaDls => [
                'desc' => 'Lakukan pengecekan akhir naskah yang lolos review DLS dan kelola seluruh akun pengguna.',
                'stats' => [['badge-check', 'brand'], ['check-circle', 'green'], ['books', 'ink'], ['users', 'violet']],
            ],
        };
    @endphp

    <x-page-header :kicker="$role->label()" title="Meja Kerja" :description="$meta['desc']">
        @if ($role === \App\Enums\Role::TimNaskah)
            <a href="{{ route('publications.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Ajukan Publikasi</a>
        @endif
    </x-page-header>

    <div class="grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($counts as $label => $value)
            <x-stat :label="$label" :value="$value" :icon="$meta['stats'][$loop->index][0]" :tone="$meta['stats'][$loop->index][1]" :delay="$loop->index * 70" />
        @endforeach
    </div>

    <div class="mt-6">
        <p class="kicker mb-2">Alur proses publikasi</p>
        <x-pipeline :counts="$pipeline" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <div class="card reveal flex flex-col" style="--d: 120ms">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="icon-tile size-8 bg-amber-soft text-amber"><x-icon name="inbox" class="size-4" /></span>
                    <h2 class="text-sm font-bold text-ink">{{ $actionLabel }}</h2>
                </div>
                <a href="{{ route($actionRoute) }}" class="link text-xs">Lihat semua &rarr;</a>
            </div>
            <div class="flex-1 space-y-2.5 p-5">
                @forelse ($actionItems as $publication)
                    <a href="{{ route('publications.show', $publication) }}" class="card-hover block rounded-lg border border-line bg-surface px-4 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-semibold text-ink">{{ $publication->title }}</p>
                            <x-status-badge :status="$publication->status" />
                        </div>
                        <p class="mt-1 font-mono text-[11px] text-faint">{{ $publication->number }} &middot; {{ $publication->user->name }}</p>
                    </a>
                @empty
                    <x-empty-state text="Tidak ada naskah yang menunggu tindakan Anda. Semua terkendali." />
                @endforelse
            </div>
        </div>

        <div class="card reveal flex flex-col" style="--d: 180ms">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="icon-tile size-8 bg-blue-soft text-brand"><x-icon name="clock" class="size-4" /></span>
                    <h2 class="text-sm font-bold text-ink">Publikasi Terbaru</h2>
                </div>
                <a href="{{ route('publications.index') }}" class="link text-xs">Lihat semua &rarr;</a>
            </div>
            <div class="flex-1 space-y-2.5 p-5">
                @forelse ($recent as $publication)
                    <a href="{{ route('publications.show', $publication) }}" class="card-hover block rounded-lg border border-line bg-surface px-4 py-3">
                        <div class="flex items-start justify-between gap-3">
                            <p class="text-sm font-semibold text-ink">{{ $publication->title }}</p>
                            <x-status-badge :status="$publication->status" />
                        </div>
                        <p class="mt-1 font-mono text-[11px] text-faint">{{ $publication->number }} &middot; {{ $publication->team->name }} &middot; {{ $publication->created_at->format('d/m/Y') }}</p>
                    </a>
                @empty
                    <x-empty-state text="Belum ada publikasi. Mulai dari pengajuan naskah pertama." />
                @endforelse
            </div>
        </div>
    </div>
@endsection