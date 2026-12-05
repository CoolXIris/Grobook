@extends('layouts.app')

@section('title', $team->exists ? 'Edit Tim' : 'Daftarkan Tim')

@section('content')
<div class="mx-auto {{ $team->exists ? 'max-w-6xl' : 'max-w-3xl' }}">
    <x-page-header
        kicker="Kelola | Petugas DLS"
        :title="$team->exists ? 'Edit Tim' : 'Daftarkan Tim'"
        :description="$team->exists ? 'Perbarui identitas tim, penugasan judul ARC, serta data ketua tim dan anggota.' : 'Daftarkan tim beserta akun Google ketua timnya. Judul ARC dapat langsung ditugaskan.'" />

    <form action="{{ $team->exists ? route('teams.update', $team) : route('teams.store') }}" method="POST" class="space-y-6">
        @csrf
        @if ($team->exists)
        @method('PUT')
        <input type="hidden" name="sync_arc" value="1">
        <input type="hidden" name="sync_members" value="1">
        @endif

        <div class="card cropmarks reveal relative z-10 p-6 sm:p-7">
            <div class="mb-5 flex items-center gap-3">
                <span class="font-mono text-xs font-semibold text-cyan">01</span>
                <h2 class="text-sm font-bold text-ink">Identitas Tim</h2>
                <span class="h-px flex-1 bg-line"></span>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-field name="code" label="Kode Tim (Otomatis)" required hint="Dibuat otomatis, tetap dapat diubah oleh Petugas DLS.">
                    <input type="text" id="code" name="code" value="{{ old('code', $team->code) }}" maxlength="50" class="input font-mono font-semibold uppercase" required>
                </x-field>
                <div class="sm:col-span-2">
                    <x-field name="name" label="Nama Tim" required hint="Mis. Tim Penyusun Naskah Sosial.">
                        <input type="text" id="name" name="name" value="{{ old('name', $team->name) }}" maxlength="255" class="input" required>
                    </x-field>
                </div>
            </div>

            @if (! $team->exists)
            <div class="mt-5">
                <x-field name="ketua_tim_email" label="Akun Google Ketua Tim (email)" required hint="Jika akun belum ada, sistem akan mendaftarkannya dengan role Ketua Tim. Akun aktif saat yang bersangkutan login dengan Google.">
                    <input type="email" id="ketua_tim_email" name="ketua_tim_email" value="{{ old('ketua_tim_email', $ketuaTimEmail) }}" maxlength="255" class="input" placeholder="nama@gmail.com" required>
                </x-field>
            </div>
            @endif
        </div>

        @php($selectedArcIds = array_map('intval', old('arc_publication_ids', $team->exists ? $team->arcPublications->pluck('id')->all() : [])))
        <div class="card reveal relative z-30 p-6 sm:p-7" style="--d: 60ms">
            <div class="mb-5 flex items-center gap-3">
                <span class="font-mono text-xs font-semibold text-cyan">02</span>
                <h2 class="text-sm font-bold text-ink">Penugasan Judul Publikasi ARC</h2>
                <span class="h-px flex-1 bg-line"></span>
            </div>
            <p class="mb-3 text-xs leading-relaxed text-muted">Pilih satu atau beberapa judul publikasi ARC melalui dropdown multilist di bawah. Judul yang sudah di-assign ke tim lain terkunci otomatis.</p>

            <div class="relative" id="arc-multilist-container">
                <button type="button"
                    id="arc-multilist-btn"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    class="flex w-full items-center justify-between rounded-lg border border-line-strong bg-card px-3.5 py-2.5 text-left text-sm text-ink transition hover:border-faint">
                    <span id="arc-multilist-summary" class="truncate font-medium">Pilih judul publikasi ARC...</span>
                    <svg id="arc-multilist-chevron" class="size-4 shrink-0 text-faint transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="arc-multilist-dropdown"
                    class="absolute z-30 mt-1.5 hidden w-full rounded-xl border border-line bg-card shadow-pop">
                    <div class="flex items-center gap-2 border-b border-line p-2.5">
                        <input type="text"
                            id="arc-multilist-search"
                            placeholder="Cari judul publikasi ARC..."
                            autocomplete="off"
                            class="input !py-1.5 !text-xs">
                        <button type="button" id="arc-select-all" class="btn btn-ghost btn-sm shrink-0">Pilih Semua</button>
                        <button type="button" id="arc-clear-all" class="btn btn-ghost btn-sm shrink-0">Reset</button>
                    </div>
                    <div class="max-h-64 divide-y divide-line/60 overflow-y-auto" role="listbox" aria-multiselectable="true">
                        @forelse ($arcPublications as $arc)
                        @php($assignedToOther = $arc->team_id !== null && $arc->team_id !== $team->id)
                        <label data-title="{{ mb_strtolower($arc->title.' '.$arc->title_en) }}"
                            data-label="{{ $arc->title }}"
                            class="arc-multilist-item flex items-start gap-3 px-3.5 py-2.5 text-sm {{ $assignedToOther ? 'cursor-not-allowed bg-paper opacity-60' : 'cursor-pointer transition-colors hover:bg-blue-soft/50' }}">
                            <input type="checkbox"
                                name="arc_publication_ids[]"
                                value="{{ $arc->id }}"
                                data-arc-title="{{ $arc->title }}"
                                class="ck arc-checkbox mt-0.5"
                                @checked(! $assignedToOther && in_array($arc->id, $selectedArcIds, true))
                            @disabled($assignedToOther)>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-ink">{{ $arc->title }}</p>
                                <p class="text-xs italic text-muted">{{ $arc->title_en }}</p>
                                @if ($assignedToOther)
                                <span class="chip mt-1 bg-paper text-muted ring-1 ring-inset ring-line-strong">Sudah di-assign ke {{ $arc->team?->name }}</span>
                                @endif
                            </div>
                        </label>
                        @empty
                        <p class="px-4 py-4 text-center text-xs text-muted">Belum ada master judul publikasi ARC.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div id="arc-selected-chips" class="mt-2 flex flex-wrap gap-1.5"></div>

            @error('arc_publication_ids')
            <p class="mt-1 text-xs font-medium text-red">{{ $message }}</p>
            @enderror
            @error('arc_publication_ids.*')
            <p class="mt-1 text-xs font-medium text-red">{{ $message }}</p>
            @enderror
        </div>

        @if ($team->exists)
        @php($oldMembers = old('members'))
        @php($rows = $oldMembers !== null
        ? collect($oldMembers)
        : $teamMembers->map(fn ($m) => [
        'id' => $m->id,
        'email' => $m->email,
        'name' => $m->name,
        'role' => ($team->ketua_tim_id === $m->id) ? 'ketua_tim' : 'tim_naskah',
        'nip' => $m->nip,
        'jabatan' => $m->jabatan,
        'phone' => $m->phone,
        ]))

        <div class="card reveal relative z-10 p-6 sm:p-7" style="--d: 120ms">
            <div class="mb-5 flex items-center gap-3">
                <span class="font-mono text-xs font-semibold text-cyan">03</span>
                <h2 id="team-members-caption" class="text-sm font-bold text-ink">Ketua Tim &amp; Anggota Tim Pembuat Naskah</h2>
                <span class="h-px flex-1 bg-line"></span>
                <button type="button" id="add-member-row-btn" class="btn btn-ghost btn-sm"><x-icon name="plus" class="size-3.5" /> Tambah Anggota</button>
            </div>
            <p class="mb-4 text-xs leading-relaxed text-muted">Seluruh data (Email, Nama, Role, NIP, Jabatan, No. Telepon) dapat diedit langsung oleh Petugas DLS. Pastikan terdapat tepat 1 akun dengan role Ketua Tim.</p>

            @error('members')
            <div class="mb-3 rounded-lg border border-red/30 bg-red-soft px-3.5 py-2.5 text-xs font-medium text-red">{{ $message }}</div>
            @enderror

            <div tabindex="0" role="region" aria-labelledby="team-members-caption" class="overflow-x-auto rounded-xl border border-line">
                <table class="min-w-full text-sm">
                    <thead class="bg-surface text-left">
                        <tr class="border-b border-line">
                            <th class="th min-w-52 !px-3">Email (Akun Google) *</th>
                            <th class="th min-w-44 !px-3">Nama *</th>
                            <th class="th min-w-48 !px-3">Role *</th>
                            <th class="th min-w-36 !px-3">NIP</th>
                            <th class="th min-w-40 !px-3">Jabatan</th>
                            <th class="th min-w-36 !px-3">No. Telepon</th>
                            <th class="th w-20 !px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="team-members-tbody" class="divide-y divide-line/60 bg-card">
                        @foreach ($rows as $idx => $member)
                        <tr class="member-row transition-colors hover:bg-surface">
                            <td class="px-3 py-2">
                                <input type="hidden" name="members[{{ $idx }}][id]" value="{{ $member['id'] ?? '' }}">
                                <input type="email"
                                    name="members[{{ $idx }}][email]"
                                    value="{{ $member['email'] ?? '' }}"
                                    maxlength="255"
                                    required
                                    placeholder="nama@gmail.com"
                                    class="input !px-2.5 !py-1.5 !text-xs">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                    name="members[{{ $idx }}][name]"
                                    value="{{ $member['name'] ?? '' }}"
                                    maxlength="255"
                                    required
                                    placeholder="Nama lengkap"
                                    class="input !px-2.5 !py-1.5 !text-xs">
                            </td>
                            <td class="px-3 py-2">
                                <select name="members[{{ $idx }}][role]"
                                    class="member-role-select input !px-2.5 !py-1.5 !text-xs font-medium">
                                    <option value="ketua_tim" @selected(($member['role'] ?? '' )==='ketua_tim' )>Ketua Tim</option>
                                    <option value="tim_naskah" @selected(($member['role'] ?? 'tim_naskah' )==='tim_naskah' )>Tim Pembuat Naskah</option>
                                </select>
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                    name="members[{{ $idx }}][nip]"
                                    value="{{ $member['nip'] ?? '' }}"
                                    maxlength="30"
                                    placeholder="NIP"
                                    class="input !px-2.5 !py-1.5 !text-xs">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                    name="members[{{ $idx }}][jabatan]"
                                    value="{{ $member['jabatan'] ?? '' }}"
                                    maxlength="255"
                                    placeholder="Jabatan"
                                    class="input !px-2.5 !py-1.5 !text-xs">
                            </td>
                            <td class="px-3 py-2">
                                <input type="text"
                                    name="members[{{ $idx }}][phone]"
                                    value="{{ $member['phone'] ?? '' }}"
                                    maxlength="30"
                                    placeholder="No. Telepon"
                                    class="input !px-2.5 !py-1.5 !text-xs">
                            </td>
                            <td class="px-3 py-2 text-right">
                                <button type="button"
                                    class="remove-member-row-btn rounded-md px-2 py-1 text-xs font-semibold text-red transition hover:bg-red-soft">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <div class="reveal flex items-center gap-3">
            <button type="submit" class="btn btn-primary"><x-icon name="check" class="size-4" /> {{ $team->exists ? 'Simpan Perubahan' : 'Daftarkan Tim' }}</button>
            <a href="{{ route('teams.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>

<script>
    (() => {
        // Dropdown Multilist Assign Judul Publikasi ARC
        const container = document.getElementById('arc-multilist-container');
        const btn = document.getElementById('arc-multilist-btn');
        const dropdown = document.getElementById('arc-multilist-dropdown');
        const chevron = document.getElementById('arc-multilist-chevron');
        const summary = document.getElementById('arc-multilist-summary');
        const chipsContainer = document.getElementById('arc-selected-chips');
        const searchInput = document.getElementById('arc-multilist-search');
        const checkboxes = Array.from(document.querySelectorAll('.arc-checkbox'));
        const items = Array.from(document.querySelectorAll('.arc-multilist-item'));

        const updateArcSummary = () => {
            if (!summary || !chipsContainer) return;
            const checked = checkboxes.filter(cb => cb.checked && !cb.disabled);
            if (checked.length === 0) {
                summary.textContent = '— Pilih judul publikasi ARC —';
                summary.classList.add('text-faint');
            } else {
                summary.textContent = `${checked.length} judul publikasi ARC dipilih`;
                summary.classList.remove('text-faint');
            }

            chipsContainer.innerHTML = '';
            checked.forEach(cb => {
                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-1.5 rounded-lg bg-blue-soft px-2.5 py-1 text-xs font-medium text-brand-deep ring-1 ring-inset ring-brand/25';
                const text = document.createElement('span');
                text.textContent = cb.dataset.arcTitle || '';
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'font-bold text-brand transition hover:text-brand-deep';
                removeBtn.textContent = '×';
                removeBtn.setAttribute('aria-label', 'Hapus pilihan');
                removeBtn.addEventListener('click', () => {
                    cb.checked = false;
                    updateArcSummary();
                });
                chip.appendChild(text);
                chip.appendChild(removeBtn);
                chipsContainer.appendChild(chip);
            });
        };

        btn?.addEventListener('click', () => {
            const isHidden = dropdown.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            chevron?.classList.toggle('rotate-180', !isHidden);
            if (!isHidden) {
                searchInput?.focus();
            }
        });

        document.addEventListener('click', (e) => {
            if (container && !container.contains(e.target)) {
                dropdown?.classList.add('hidden');
                btn?.setAttribute('aria-expanded', 'false');
                chevron?.classList.remove('rotate-180');
            }
        });

        searchInput?.addEventListener('input', () => {
            const q = searchInput.value.trim().toLowerCase();
            items.forEach(item => {
                const hay = item.dataset.title || '';
                item.classList.toggle('hidden', q.length > 0 && !hay.includes(q));
            });
        });

        document.getElementById('arc-select-all')?.addEventListener('click', () => {
            checkboxes.forEach(cb => {
                if (!cb.disabled && !cb.closest('.arc-multilist-item')?.classList.contains('hidden')) {
                    cb.checked = true;
                }
            });
            updateArcSummary();
        });

        document.getElementById('arc-clear-all')?.addEventListener('click', () => {
            checkboxes.forEach(cb => {
                if (!cb.disabled) cb.checked = false;
            });
            updateArcSummary();
        });

        checkboxes.forEach(cb => cb.addEventListener('change', updateArcSummary));
        updateArcSummary();

        // Tabel Anggota Tim Dinamis (pada halaman Edit Tim)
        const tbody = document.getElementById('team-members-tbody');
        const addRowBtn = document.getElementById('add-member-row-btn');
        let rowCounter = tbody ? tbody.querySelectorAll('.member-row').length : 0;

        const bindRowEvents = (row) => {
            row.querySelector('.remove-member-row-btn')?.addEventListener('click', () => {
                row.remove();
            });

            // Bila sebuah baris diubah menjadi Ketua Tim, otomatis ubah baris lain menjadi Tim Pembuat Naskah
            const roleSelect = row.querySelector('.member-role-select');
            roleSelect?.addEventListener('change', () => {
                if (roleSelect.value === 'ketua_tim' && tbody) {
                    tbody.querySelectorAll('.member-role-select').forEach(other => {
                        if (other !== roleSelect && other.value === 'ketua_tim') {
                            other.value = 'tim_naskah';
                        }
                    });
                }
            });
        };

        tbody?.querySelectorAll('.member-row').forEach(bindRowEvents);

        addRowBtn?.addEventListener('click', () => {
            if (!tbody) return;
            const idx = rowCounter++;
            const tr = document.createElement('tr');
            tr.className = 'member-row transition-colors hover:bg-surface';
            tr.innerHTML = `
                    <td class="px-3 py-2">
                        <input type="hidden" name="members[${idx}][id]" value="">
                        <input type="email" name="members[${idx}][email]" maxlength="255" required placeholder="nama@gmail.com" class="input !px-2.5 !py-1.5 !text-xs">
                    </td>
                    <td class="px-3 py-2">
                        <input type="text" name="members[${idx}][name]" maxlength="255" required placeholder="Nama lengkap" class="input !px-2.5 !py-1.5 !text-xs">
                    </td>
                    <td class="px-3 py-2">
                        <select name="members[${idx}][role]" class="member-role-select input !px-2.5 !py-1.5 !text-xs font-medium">
                            <option value="ketua_tim">Ketua Tim</option>
                            <option value="tim_naskah" selected>Tim Pembuat Naskah</option>
                        </select>
                    </td>
                    <td class="px-3 py-2">
                        <input type="text" name="members[${idx}][nip]" maxlength="30" placeholder="NIP" class="input !px-2.5 !py-1.5 !text-xs">
                    </td>
                    <td class="px-3 py-2">
                        <input type="text" name="members[${idx}][jabatan]" maxlength="255" placeholder="Jabatan" class="input !px-2.5 !py-1.5 !text-xs">
                    </td>
                    <td class="px-3 py-2">
                        <input type="text" name="members[${idx}][phone]" maxlength="30" placeholder="No. Telepon" class="input !px-2.5 !py-1.5 !text-xs">
                    </td>
                    <td class="px-3 py-2 text-right">
                        <button type="button" class="remove-member-row-btn rounded-md px-2 py-1 text-xs font-semibold text-red transition hover:bg-red-soft">Hapus</button>
                    </td>
                `;
            tbody.appendChild(tr);
            bindRowEvents(tr);
            tr.querySelector('input[type="email"]')?.focus();
        });
    })();
</script>
@endsection