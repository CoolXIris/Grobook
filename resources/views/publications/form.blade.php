@extends('layouts.app')

@php($isEdit = $publication !== null)

@section('title', $isEdit ? 'Perbaiki Naskah' : 'Pengajuan Publikasi '.$type->label())

@section('content')
    <x-page-header :kicker="$isEdit ? 'Perbaikan revisi' : 'Pengajuan '.$type->label()" :title="$isEdit ? 'Perbaiki Naskah' : 'Form Pengajuan Publikasi'" :description="$isEdit ? 'Perbaiki metadata atau file sesuai catatan revisi, lalu ajukan ulang ke tahap review.' : 'Lengkapi metadata dan unggah softcopy PDF naskah beserta link Drive file mentah.'" />

    @if ($isEdit && $openRevision)
        <div class="reveal mb-6 rounded-xl border border-amber/30 bg-amber-soft p-5 shadow-card">
            <div class="flex items-start gap-3">
                <span class="icon-tile bg-amber text-white"><x-icon name="alert" class="size-5" /></span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-sm font-bold text-amber">Catatan revisi dari {{ $openRevision->requester->name }}</h2>
                        <span class="badge-revisi">{{ $openRevision->stage->label() }}</span>
                    </div>
                    <p class="mt-0.5 font-mono text-[11px] text-amber/80">{{ $openRevision->created_at->format('d/m/Y H:i') }} WIB</p>
                    <p class="note mt-3 whitespace-pre-line border-amber/20 bg-card/70 text-sm leading-relaxed">{{ $openRevision->comment }}</p>
                    @if ($openRevision->file_path)
                        <a href="{{ route('files.revision', $openRevision) }}" target="_blank" class="chip mt-3 bg-amber text-white transition hover:bg-[#96590a]">
                            <x-icon name="file" class="size-3.5" /> Unduh file detail revisi (PDF)
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
        <form method="POST" action="{{ $isEdit ? route('publications.update', $publication) : route('publications.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @else
                <input type="hidden" name="type" value="{{ $type->value }}">
            @endif

            <div class="card reveal relative z-20">
                <div class="flex items-center gap-3 rounded-t-xl border-b border-line bg-surface px-6 py-4">
                    <span class="font-mono text-xs font-semibold text-brand">01</span>
                    <h2 class="text-sm font-bold text-ink">Metadata Publikasi {{ $type->label() }}</h2>
                </div>
                <div class="grid gap-5 p-6">
                    @if ($type === \App\Enums\PublicationType::Arc)
                        <x-field name="arc_publication_id" label="Judul Publikasi (ARC)" required hint="Judul publikasi ARC diatur oleh Petugas DLS sesuai tim Anda.">
                            <select name="arc_publication_id" id="arc_publication_id" class="input" required>
                                <option value="">— Pilih judul publikasi —</option>
                                @foreach ($arcTitles as $arc)
                                    <option value="{{ $arc->id }}" data-title-en="{{ $arc->title_en }}" @selected(old('arc_publication_id', $publication?->arc_publication_id) == $arc->id)>{{ $arc->title }}</option>
                                @endforeach
                            </select>
                            @if ($arcTitles->isEmpty())
                                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-amber"><x-icon name="alert" class="size-3.5" /> Belum ada judul ARC yang di-assign ke tim Anda. Hubungi Petugas DLS.</p>
                            @endif
                        </x-field>
                        <x-field name="title_en_preview" label="Judul Inggris (otomatis)">
                            <input type="text" id="title_en_preview" class="input" readonly placeholder="Mengikuti judul yang dipilih">
                        </x-field>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="frequency" label="Frekuensi Terbit" required>
                                <select name="frequency" class="input" required>
                                    <option value="">— Pilih frekuensi —</option>
                                    @foreach (\App\Enums\Frequency::cases() as $frequency)
                                        <option value="{{ $frequency->value }}" @selected(old('frequency', $publication?->frequency?->value) === $frequency->value)>{{ $frequency->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field name="language" label="Bahasa" required>
                                <select name="language" class="input" required>
                                    <option value="">— Pilih bahasa —</option>
                                    @foreach (\App\Enums\Language::cases() as $language)
                                        <option value="{{ $language->value }}" @selected(old('language', $publication?->language?->value) === $language->value)>{{ $language->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>
                        <x-field name="release_date" label="Jadwal Rilis" required hint="Format mm/dd/yyyy — ketik angka, garis miring terisi otomatis. Contoh: 08/17/2026.">
                            <input type="text" name="release_date" id="release_date" data-date-mask inputmode="numeric" class="input font-mono" placeholder="mm/dd/yyyy" value="{{ old('release_date', $publication?->release_date?->format('m/d/Y')) }}" required>
                        </x-field>
                    @else
                        @php($activeTeam = $publication?->team ?? auth()->user()->team)
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="team_name_preview" label="Tim Pembuat Naskah (otomatis)">
                                <input type="text" id="team_name_preview" class="input" value="{{ $activeTeam?->name ?? '-' }}" readonly>
                            </x-field>
                            <x-field name="team_code_preview" label="Kode Tim (otomatis)">
                                <input type="text" id="team_code_preview" class="input font-mono" value="{{ $activeTeam?->code ?? '-' }}" readonly>
                            </x-field>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-[140px_1fr]">
                            <x-field name="year" label="Tahun Terbit" required>
                                <input type="number" name="year" id="year" class="input font-mono" min="1900" max="2100" value="{{ old('year', $publication?->year ?? date('Y')) }}" required>
                            </x-field>
                            <x-field name="title" label="Judul" required>
                                <input type="text" name="title" id="title" class="input" value="{{ old('title', $publication?->title) }}" required>
                            </x-field>
                        </div>
                        <x-field name="title_en" label="Judul Inggris">
                            <input type="text" name="title_en" id="title_en" class="input" value="{{ old('title_en', $publication?->title_en) }}">
                        </x-field>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="release_date" label="Estimasi Rilis" required hint="Format mm/dd/yyyy, contoh 08/17/2026.">
                                <input type="text" name="release_date" id="release_date" data-date-mask inputmode="numeric" class="input font-mono" placeholder="mm/dd/yyyy" value="{{ old('release_date', $publication?->release_date?->format('m/d/Y')) }}" required>
                            </x-field>
                            <x-field name="language" label="Bahasa" required>
                                <select name="language" class="input" required>
                                    <option value="">— Pilih bahasa —</option>
                                    @foreach (\App\Enums\Language::cases() as $language)
                                        <option value="{{ $language->value }}" @selected(old('language', $publication?->language?->value) === $language->value)>{{ $language->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="frequency" label="Frekuensi Terbit" required>
                                <select name="frequency" class="input" required>
                                    <option value="">— Pilih frekuensi —</option>
                                    @foreach (\App\Enums\Frequency::cases() as $frequency)
                                        <option value="{{ $frequency->value }}" @selected(old('frequency', $publication?->frequency?->value) === $frequency->value)>{{ $frequency->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field name="pages_arabic" label="Jumlah Halaman Arab" required>
                                <input type="number" name="pages_arabic" id="pages_arabic" class="input font-mono" min="1" value="{{ old('pages_arabic', $publication?->pages_arabic) }}" required>
                            </x-field>
                        </div>
                        @php($rawRomawi = old('pages_romawi', $publication?->pages_romawi))
                        @php($displayRomawi = is_numeric($rawRomawi) ? \App\Support\RomanNumeral::fromInt((int) $rawRomawi) : (string) $rawRomawi)
                        @php($romanOptions = \App\Support\RomanNumeral::evenUpTo100())
                        <x-field name="pages_romawi" label="Jumlah Halaman Romawi" required hint="Ketik angka romawi genap (II s.d. C) untuk memilih dari daftar.">
                            <div class="relative" id="romawi-combobox">
                                <input type="text"
                                       name="pages_romawi"
                                       id="pages_romawi"
                                       class="input font-mono"
                                       value="{{ $displayRomawi }}"
                                       placeholder="Ketik mis. II, IV, VIII, X..."
                                       autocomplete="off"
                                       role="combobox"
                                       aria-autocomplete="list"
                                       aria-expanded="false"
                                       aria-controls="romawi-listbox"
                                       required>
                                <ul id="romawi-listbox"
                                    role="listbox"
                                    class="absolute z-30 mt-1 hidden max-h-52 w-full overflow-y-auto rounded-lg border border-line bg-card py-1 text-sm shadow-pop">
                                    @foreach ($romanOptions as $num => $roman)
                                        <li role="option"
                                            data-roman="{{ $roman }}"
                                            data-number="{{ $num }}"
                                            class="romawi-option flex cursor-pointer items-center justify-between px-3 py-1.5 text-ink hover:bg-blue-soft hover:text-brand-deep">
                                            <span class="font-mono font-semibold">{{ $roman }}</span>
                                            <span class="text-xs text-faint">{{ $num }} halaman</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </x-field>
                        <x-field name="has_cooperation" label="Kerjasama dengan Instansi Luar?" required>
                            <div class="flex gap-2 pt-0.5">
                                <label>
                                    <input type="radio" name="has_cooperation" value="1" class="sr-only" @checked(old('has_cooperation', $publication?->has_cooperation ? '1' : '0') === '1') required>
                                    <span class="seg-label">Ya</span>
                                </label>
                                <label>
                                    <input type="radio" name="has_cooperation" value="0" class="sr-only" @checked(old('has_cooperation', $publication?->has_cooperation ? '1' : '0') === '0')>
                                    <span class="seg-label">Tidak</span>
                                </label>
                            </div>
                        </x-field>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="published_for" label="Diterbitkan untuk" required>
                                <select name="published_for" class="input" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (\App\Enums\PublishedFor::cases() as $publishedFor)
                                        <option value="{{ $publishedFor->value }}" @selected(old('published_for', $publication?->published_for?->value) === $publishedFor->value)>{{ $publishedFor->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field name="cover_maker" label="Pembuat Cover" required>
                                <select name="cover_maker" class="input" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (\App\Enums\CoverMaker::cases() as $coverMaker)
                                        <option value="{{ $coverMaker->value }}" @selected(old('cover_maker', $publication?->cover_maker?->value) === $coverMaker->value)>{{ $coverMaker->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <x-field name="orientation" label="Orientasi" required>
                                <select name="orientation" class="input" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (\App\Enums\Orientation::cases() as $orientation)
                                        <option value="{{ $orientation->value }}" @selected(old('orientation', $publication?->orientation?->value) === $orientation->value)>{{ $orientation->label() }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                            <x-field name="paper_size" label="Ukuran Kertas" required>
                                <select name="paper_size" class="input" required>
                                    <option value="">— Pilih —</option>
                                    @foreach (\App\Http\Requests\StorePublicationRequest::PAPER_SIZES as $sizeKey => $sizeLabel)
                                        <option value="{{ $sizeKey }}" @selected(old('paper_size', $publication?->paper_size) === $sizeKey)>{{ $sizeLabel }}</option>
                                    @endforeach
                                </select>
                            </x-field>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card reveal overflow-hidden" style="--d: 80ms">
                <div class="flex items-center gap-3 border-b border-line bg-surface px-6 py-4">
                    <span class="font-mono text-xs font-semibold text-brand">02</span>
                    <h2 class="text-sm font-bold text-ink">File Naskah</h2>
                </div>
                <div class="grid gap-5 p-6">
                    @if ($isEdit && $publication->latestFile)
                        <p class="note flex flex-wrap items-center gap-x-2 gap-y-1 text-sm">
                            <x-icon name="file" class="size-4 text-brand" />
                            File saat ini:
                            <a href="{{ route('files.publication', $publication->latestFile) }}" target="_blank" class="link">{{ $publication->latestFile->original_name }}</a>
                            <span class="chip bg-blue-soft text-brand-deep">v{{ $publication->latestFile->version }}</span>
                            <span class="text-xs text-muted">Kosongkan jika tidak mengganti file.</span>
                        </p>
                    @endif
                    <x-field name="file" label="Softcopy Naskah Publikasi (PDF)" :required="! $isEdit" hint="Maksimal 30 MB. Seret file ke area di bawah atau klik untuk memilih.">
                        <x-dropzone name="file" :required="! $isEdit" />
                    </x-field>
                    <x-field name="drive_link" label="Link Drive File Mentah Naskah" required hint="Link Google Drive berisi file mentah (docx/excel/referensi) sebelum menjadi PDF.">
                        <input type="url" name="drive_link" id="drive_link" class="input" placeholder="https://drive.google.com/..." value="{{ old('drive_link', $publication?->latestFile?->drive_link) }}" required>
                    </x-field>
                </div>
            </div>

            <div class="reveal flex items-center justify-end gap-3" style="--d: 140ms">
                <a href="{{ $isEdit ? route('publications.show', $publication) : route('publications.create') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="send" class="size-4" />
                    {{ $isEdit ? 'Ajukan Ulang Hasil Revisi' : 'Submit Pengajuan Publikasi' }}
                </button>
            </div>
        </form>

        <aside class="hidden lg:block">
            <div class="sticky top-24 space-y-4">
                <div class="card reveal p-5" style="--d: 100ms">
                    <p class="kicker mb-3">Ringkasan</p>
                    <div class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-muted">Tipe</span>
                            <x-type-chip :type="$type" />
                        </div>
                        @if ($type === \App\Enums\PublicationType::NonArc)
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Tim</span>
                                <span class="text-right font-semibold">{{ $activeTeam?->name ?? '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-muted">Kode tim</span>
                                <span class="font-mono text-xs font-semibold">{{ $activeTeam?->code ?? '-' }}</span>
                            </div>
                        @else
                            <p class="text-xs leading-relaxed text-muted">Judul diambil dari master ARC yang di-assign ke tim Anda oleh Petugas DLS.</p>
                        @endif
                    </div>
                </div>
                <div class="card reveal p-5" style="--d: 160ms">
                    <p class="kicker mb-3">Setelah submit</p>
                    <ol class="space-y-3">
                        @foreach ([['clipboard', 'Ketua tim memeriksa konten & mengisi kartu kendali'], ['layout', 'Petugas DLS review layout & non-konten'], ['badge-check', 'Ketua DLS pengecekan akhir'], ['download', 'Selesai — dokumen final siap diunduh']] as $i => $step)
                            <li class="flex gap-3">
                                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-blue-soft font-mono text-[10px] font-semibold text-brand-deep">{{ $i + 1 }}</span>
                                <span class="text-xs leading-relaxed text-muted">{{ $step[1] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
                <div class="rounded-xl border border-brand/20 bg-blue-soft p-5">
                    <p class="flex items-center gap-2 text-xs font-bold text-brand-deep"><x-icon name="sparkle" class="size-4" /> Tips</p>
                    <p class="mt-2 text-xs leading-relaxed text-brand-deep/80">Pastikan PDF sudah sesuai pedoman publikasi (kover, katalog, penomoran halaman) agar lolos kartu kendali tanpa revisi.</p>
                </div>
            </div>
        </aside>
    </div>

    <script>
        const arcSelect = document.getElementById('arc_publication_id');
        const preview = document.getElementById('title_en_preview');
        const syncPreview = () => {
            if (!arcSelect || !preview) return;
            preview.value = arcSelect.selectedOptions[0]?.dataset.titleEn ?? '';
        };
        arcSelect?.addEventListener('change', syncPreview);
        syncPreview();

        const romawiInput = document.getElementById('pages_romawi');
        const romawiListbox = document.getElementById('romawi-listbox');
        if (romawiInput && romawiListbox) {
            const options = Array.from(romawiListbox.querySelectorAll('.romawi-option'));

            const filterRomawi = () => {
                const query = romawiInput.value.trim().toUpperCase();
                if (query.length === 0) {
                    romawiListbox.classList.add('hidden');
                    romawiInput.setAttribute('aria-expanded', 'false');
                    return;
                }

                let visibleCount = 0;
                options.forEach(opt => {
                    const roman = opt.dataset.roman || '';
                    const num = opt.dataset.number || '';
                    const match = roman.includes(query) || num.startsWith(query);
                    opt.classList.toggle('hidden', !match);
                    if (match) visibleCount++;
                });

                const show = visibleCount > 0;
                romawiListbox.classList.toggle('hidden', !show);
                romawiInput.setAttribute('aria-expanded', show ? 'true' : 'false');
            };

            romawiInput.addEventListener('input', filterRomawi);

            options.forEach(opt => {
                opt.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    romawiInput.value = opt.dataset.roman || '';
                    romawiListbox.classList.add('hidden');
                    romawiInput.setAttribute('aria-expanded', 'false');
                });
            });

            document.addEventListener('click', (e) => {
                if (!document.getElementById('romawi-combobox')?.contains(e.target)) {
                    romawiListbox.classList.add('hidden');
                    romawiInput.setAttribute('aria-expanded', 'false');
                }
            });
        }
    </script>
@endsection