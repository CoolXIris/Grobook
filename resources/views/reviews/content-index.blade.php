@extends('layouts.app')

@section('title', 'Review Konten')

@section('content')
<x-page-header
    kicker="Tahap 02 | Ketua Tim"
    title="Review Konten"
    description="Naskah dari anggota tim Anda yang menunggu pemeriksaan konten. Buka detail untuk memeriksa naskah, mengisi kartu kendali, dan menyetujui atau meminta revisi.">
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

<x-publication-table id="review-table" :publications="$publications" empty-text="Tidak ada naskah yang menunggu pemeriksaan konten." />
@endsection