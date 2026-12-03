@extends('layouts.app')

@section('title', 'Daftar Publikasi')

@section('content')
    <x-page-header kicker="Arsip" title="Daftar Publikasi" description="Seluruh naskah dalam cakupan peran Anda, dari pengajuan hingga terbit. Saring berdasarkan status atau cari judul, nomor, pembuat, maupun tim.">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-faint" />
            <input type="search" data-table-search data-target="#pub-table" data-count="#pub-search-count"
                   placeholder="Cari judul / nomor / tim..." class="input !w-64 !pl-9" aria-label="Cari publikasi">
        </div>
        <span id="pub-search-count" class="font-mono text-xs text-muted"></span>
    </x-page-header>

    <div class="reveal mb-4 flex flex-wrap items-center gap-2" style="--d: 60ms">
        <a href="{{ route('publications.index') }}" class="{{ $statusFilter === null ? 'btn btn-primary btn-sm !rounded-full' : 'btn btn-ghost btn-sm !rounded-full' }}">Semua</a>
        @foreach ($statuses as $status)
            <a href="{{ route('publications.index', ['status' => $status->value]) }}" class="{{ $statusFilter === $status ? 'btn btn-primary btn-sm !rounded-full' : 'btn btn-ghost btn-sm !rounded-full' }}">{{ $status->label() }}</a>
        @endforeach
    </div>

    <x-publication-table id="pub-table" :publications="$publications" empty-text="Belum ada publikasi pada filter ini." />
@endsection