@extends('layouts.app')

@section('title', 'Ajukan Publikasi')

@section('content')
    <x-page-header kicker="Pengajuan baru" title="Pilih Tipe Publikasi" description="ARC (Agenda Rilis Kegiatan) memiliki judul yang sudah ditetapkan BPS; NON ARC berada di luar agenda rilis rutin dan membutuhkan metadata lengkap." />

    <div class="grid gap-5 sm:grid-cols-2">
        <a href="{{ route('publications.create-form', 'arc') }}" class="card card-hover cropmarks reveal group flex flex-col p-7" style="--d: 60ms">
            <div class="flex items-center justify-between">
                <span class="icon-tile bg-blue-soft text-brand"><x-icon name="books" class="size-5" /></span>
                <span class="font-mono text-[10px] tracking-[0.2em] text-faint">TIPE 01</span>
            </div>
            <h2 class="mt-5 font-display text-xl font-bold text-ink transition-colors group-hover:text-brand-deep">Publikasi ARC</h2>
            <p class="mt-2 text-sm leading-relaxed text-muted">Judul &amp; judul Inggris dipilih dari master ARC yang di-assign ke tim Anda. Lengkapi frekuensi terbit, bahasa, dan jadwal rilis.</p>
            <ul class="mt-4 space-y-1.5 text-xs text-muted">
                <li class="flex items-center gap-2"><x-icon name="check" class="size-3.5 text-green" /> Judul terstandar sesuai katalog BPS</li>
                <li class="flex items-center gap-2"><x-icon name="check" class="size-3.5 text-green" /> Judul Inggris terisi otomatis</li>
            </ul>
            <p class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-brand">Pilih ARC <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></p>
        </a>

        <a href="{{ route('publications.create-form', 'non_arc') }}" class="card card-hover cropmarks reveal group flex flex-col p-7" style="--d: 120ms">
            <div class="flex items-center justify-between">
                <span class="icon-tile bg-violet-soft text-violet"><x-icon name="book" class="size-5" /></span>
                <span class="font-mono text-[10px] tracking-[0.2em] text-faint">TIPE 02</span>
            </div>
            <h2 class="mt-5 font-display text-xl font-bold text-ink transition-colors group-hover:text-violet">Publikasi NON ARC</h2>
            <p class="mt-2 text-sm leading-relaxed text-muted">Metadata lengkap: tahun terbit, judul, estimasi rilis, halaman romawi &amp; arab, kerjasama, pembuat cover, orientasi, dan ukuran kertas.</p>
            <ul class="mt-4 space-y-1.5 text-xs text-muted">
                <li class="flex items-center gap-2"><x-icon name="check" class="size-3.5 text-green" /> Halaman romawi genap (II&ndash;C)</li>
                <li class="flex items-center gap-2"><x-icon name="check" class="size-3.5 text-green" /> Spesifikasi cetak lengkap</li>
            </ul>
            <p class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-violet">Pilih NON ARC <x-icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" /></p>
        </a>
    </div>
@endsection