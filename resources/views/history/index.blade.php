@extends('layouts.app')

@section('title', 'Histori Publikasi')

@section('content')
    <x-page-header
        kicker="Arsip"
        title="Histori Publikasi"
        description="Publikasi yang telah selesai (disetujui Ketua DLS) sesuai cakupan peran Anda. Klik Detail untuk melihat metadata, versi file, kartu kendali, dan timeline lengkap.">
        <x-slot:actions>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" />
                <input type="search" placeholder="Cari judul, nomor, pembuat..." class="input !w-64 !pl-9" data-table-search data-target="#history-table" data-count="#history-search-count">
            </div>
        </x-slot:actions>
    </x-page-header>

    <div class="reveal mb-4 flex items-center gap-2">
        <span class="badge-done">{{ $publications->total() }} terbit</span>
        <span id="history-search-count" class="font-mono text-xs text-faint"></span>
    </div>

    <x-publication-table id="history-table" :publications="$publications" empty-text="Belum ada publikasi yang selesai." />
@endsection