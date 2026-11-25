@extends('layouts.app')

@section('title', $section->exists ? 'Edit Bagian Kartu Kendali' : 'Tambah Bagian Kartu Kendali')

@section('content')
<div class="mx-auto max-w-2xl">
    <x-page-header
        kicker="Kelola | Kartu Kendali"
        :title="$section->exists ? 'Edit Bagian Kartu Kendali' : 'Tambah Bagian Kartu Kendali'"
        description="Bagian adalah kategori besar pada kartu kendali, misalnya PERATURAN UMUM atau PEMANFAATAN ADOBE." />

    <div class="card cropmarks reveal p-6 sm:p-7">
        <form action="{{ $section->exists ? route('checklist-sections.update', $section) : route('checklist-sections.store') }}" method="POST" class="space-y-5">
            @csrf
            @if ($section->exists)
            @method('PUT')
            @endif

            <div class="grid gap-4 sm:grid-cols-3">
                <x-field name="position" label="Nomor Urut Bagian" required hint="Mis. 8">
                    <input type="number" id="position" name="position" value="{{ old('position', $section->position) }}" min="1" max="999" class="input font-mono" required>
                </x-field>
                <div class="sm:col-span-2">
                    <x-field name="name" label="Judul Bagian Kartu Kendali" required hint="Mis. PEMANFAATAN ADOBE">
                        <input type="text" id="name" name="name" value="{{ old('name', $section->name) }}" maxlength="255" class="input" required>
                    </x-field>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn btn-primary"><x-icon name="check" class="size-4" /> {{ $section->exists ? 'Simpan Perubahan' : 'Tambah Bagian' }}</button>
                <a href="{{ route('checklist-items.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection