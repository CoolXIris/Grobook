@extends('layouts.app')

@section('title', 'Penyimpanan Google Drive')

@section('content')
<x-page-header
    kicker="Pengaturan | Ketua DLS"
    title="Penyimpanan Google Drive"
    description="Hubungkan satu akun Gmail khusus Grobook. File publikasi akan disimpan di Drive akun tersebut dan tetap diakses melalui izin Grobook.">
    <x-slot:actions>
        <a href="{{ route('google-drive.connect') }}" class="btn btn-primary">
            <x-icon name="drive" class="size-4" />
            {{ $connection ? 'Hubungkan ulang akun ini' : 'Hubungkan akun Gmail' }}
        </a>
    </x-slot:actions>
</x-page-header>

@error('google_drive')
<div class="mb-4 flex items-center gap-2.5 rounded-lg border border-red/30 bg-red-soft px-4 py-3 text-sm font-medium text-red">
    <x-icon name="alert" class="size-4 shrink-0" /> {{ $message }}
</div>
@enderror

<section class="card max-w-3xl p-5 sm:p-6">
    @if ($connection)
        <div class="flex items-start gap-3">
            <span class="icon-tile size-10 shrink-0 bg-green-soft text-green"><x-icon name="drive" class="size-5" /></span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-ink">Google Drive terhubung</p>
                <p class="mt-1 break-all text-sm text-muted">{{ $connection->email }}</p>
                <p class="mt-3 text-sm leading-6 text-muted">File baru disimpan pada Drive akun ini dan memakai kuota penyimpanan akun tersebut. Grobook tidak membuat folder khusus dan file tetap privat; pengguna mengaksesnya melalui halaman publikasi sesuai hak aksesnya.</p>
            </div>
        </div>
    @else
        <div class="flex items-start gap-3">
            <span class="icon-tile size-10 shrink-0 bg-amber-soft text-amber"><x-icon name="drive" class="size-5" /></span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-ink">Google Drive belum terhubung</p>
                <p class="mt-1 text-sm leading-6 text-muted">Gunakan akun Gmail khusus penyimpanan Grobook. Setelah akun terhubung, PDF naskah, kartu kendali, dan ZIP akan disimpan di Drive akun tersebut dan memakai kuotanya.</p>
            </div>
        </div>
    @endif

    <div class="mt-5 rounded-lg border border-line bg-surface px-4 py-3 text-xs leading-5 text-muted">
        Hubungkan akun yang sama saat melakukan otorisasi ulang. Mengganti akun Drive akan membuat file yang tersimpan di akun lama tidak dapat diakses oleh Grobook.
    </div>
</section>
@endsection
