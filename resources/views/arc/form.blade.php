@extends('layouts.app')

@section('title', $arcPublication->exists ? 'Edit Judul ARC' : 'Tambah Judul ARC')

@section('content')
<div class="mx-auto max-w-2xl">
    <x-page-header
        kicker="Kelola | Publikasi ARC"
        :title="$arcPublication->exists ? 'Edit Judul ARC' : 'Tambah Judul ARC'"
        description="Judul ini akan tersedia pada form pengajuan publikasi ARC dan dapat ditugaskan ke tim tertentu." />

    <div class="card cropmarks reveal p-6 sm:p-7">
        <form action="{{ $arcPublication->exists ? route('arc-publications.update', $arcPublication) : route('arc-publications.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($arcPublication->exists)
            @method('PUT')
            @endif

            <x-field name="title" label="Judul Publikasi (Indonesia)" required>
                <input type="text" id="title" name="title" value="{{ old('title', $arcPublication->title) }}" maxlength="500" class="input" required>
            </x-field>

            <x-field name="title_en" label="Judul Publikasi (Inggris)" required>
                <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $arcPublication->title_en) }}" maxlength="500" class="input" required>
            </x-field>

            <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-line bg-surface px-4 py-3 text-sm font-semibold text-ink">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="ck" @checked(old('is_active', $arcPublication->is_active ?? true))>
                Aktif (bisa dipilih pada pengajuan ARC baru)
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn btn-primary"><x-icon name="check" class="size-4" /> {{ $arcPublication->exists ? 'Simpan Perubahan' : 'Tambah Judul' }}</button>
                <a href="{{ route('arc-publications.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection