@extends('layouts.app')

@section('title', 'Penyimpanan Google Drive')

@section('content')
<x-page-header
    kicker="Pengaturan | Ketua DLS"
    title="Penyimpanan Google Drive"
    description="Secara default file disimpan ke Google Drive akun Ketua DLS. Ketua DLS dapat memilih atau mengganti akun Google Drive lain kapan saja bila diperlukan.">
    <x-slot:actions>
        <div class="flex flex-wrap items-center gap-2">
            @if ($connection)
                <form action="{{ route('google-drive.reset') }}" method="POST" onsubmit="return confirm('Kembalikan penyimpanan ke default akun Google Ketua DLS?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ghost">Gunakan Default Ketua DLS</button>
                </form>
            @endif
            <a href="{{ route('google-drive.connect') }}" class="btn btn-primary">
                <x-icon name="drive" class="size-4" />
                {{ $connection ? 'Ganti / Hubungkan Akun Lain' : 'Pilih Akun Gmail Lain' }}
            </a>
        </div>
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
                <p class="text-sm font-bold text-ink">Google Drive terhubung ke akun khusus</p>
                <p class="mt-1 break-all font-mono text-sm text-muted">{{ $connection->email }}</p>
                <p class="mt-3 text-sm leading-6 text-muted">File baru disimpan pada Drive akun ini dan memakai kuota penyimpanan akun tersebut. Klik tombol di atas jika ingin mengganti ke akun Gmail lain atau kembali ke default Ketua DLS.</p>
            </div>
        </div>
    @elseif ($defaultKetuaDls)
        <div class="flex items-start gap-3">
            <span class="icon-tile size-10 shrink-0 bg-blue-soft text-brand-deep"><x-icon name="drive" class="size-5" /></span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-ink">Menggunakan Default Akun Google Ketua DLS</p>
                <p class="mt-1 break-all font-mono text-sm text-muted">{{ $defaultKetuaDls->email }}</p>
                <p class="mt-3 text-sm leading-6 text-muted">Karena belum ada akun khusus yang disetel, seluruh file publikasi, kartu kendali, dan revisi otomatis disimpan di Google Drive akun Ketua DLS di atas. Anda tetap dapat memilih akun Gmail lain kapan saja.</p>
            </div>
        </div>
    @else
        <div class="flex items-start gap-3">
            <span class="icon-tile size-10 shrink-0 bg-amber-soft text-amber"><x-icon name="drive" class="size-5" /></span>
            <div class="min-w-0">
                <p class="text-sm font-bold text-ink">Google Drive belum terhubung</p>
                <p class="mt-1 text-sm leading-6 text-muted">Silakan login dengan Google sebagai Ketua DLS atau klik "Pilih Akun Gmail Lain" untuk menghubungkan akun Google Drive penyimpanan Grobook.</p>
            </div>
        </div>
    @endif

    <div class="mt-5 rounded-lg border border-line bg-surface px-4 py-3 text-xs leading-5 text-muted">
        Catatan: File yang sudah tersimpan di akun Drive sebelumnya tetap memiliki tautan masing-masing. Pastikan akun lama tidak menghapus file tersebut agar tautan di Grobook tetap dapat dibuka.
    </div>
</section>
@endsection
