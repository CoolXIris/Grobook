@extends('layouts.app')

@section('title', 'Review Layout & Non-Konten')

@section('content')
<x-page-header
    kicker="Tahap 03 | Petugas DLS"
    title="Review Layout &amp; Non-Konten"
    description="Naskah yang sudah disetujui ketua tim dan menunggu pemeriksaan layout & non-konten. Buka detail untuk meneruskan ke Ketua DLS atau mengajukan revisi.">
    <x-slot:actions>
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-faint" />
            <input type="search" placeholder="Cari judul, nomor, pembuat..." class="input !w-64 !pl-9" data-table-search data-target="#review-table" data-count="#review-search-count">
        </div>
    </x-slot:actions>
</x-page-header>

<div class="reveal mb-4 flex items-center gap-2">
    <span class="badge-wait">{{ $publications->total() }} menunggu</span>
    <span id="review-search-count" class="font-mono text-xs text-faint"></span>
</div>

<x-publication-table id="review-table" :publications="$publications" empty-text="Tidak ada naskah yang menunggu review layout." />
@endsection