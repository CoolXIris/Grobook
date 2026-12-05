@extends('layouts.app')

@section('title', 'Kartu Kendali — Butir Pemeriksaan')

@section('content')
<x-page-header
    kicker="Kelola | Petugas DLS"
    title="Butir Kartu Kendali"
    description="Kelola bagian (judul kategori) dan butir pemeriksaan kartu kendali kualitas. Bagian maupun butir dapat ditambah, diubah, atau dihapus kapan saja.">
    <x-slot:actions>
        <a href="{{ route('checklist-sections.create') }}" class="btn btn-ghost"><x-icon name="layers" class="size-4" /> Tambah Bagian</a>
        <a href="{{ route('checklist-items.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Tambah Butir</a>
    </x-slot:actions>
</x-page-header>

@foreach ($sections as $section)
<div class="card reveal mb-6 overflow-hidden" style="--d: {{ $loop->index * 60 }}ms">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-surface px-5 py-3.5">
        <div class="flex min-w-0 items-center gap-3">
            <span class="icon-tile size-8 bg-deep font-mono text-xs font-semibold text-cyan">{{ str_pad((string) $section->position, 2, '0', STR_PAD_LEFT) }}</span>
            <h2 class="text-sm font-bold uppercase tracking-wide text-ink">{{ $section->name }}</h2>
            <span class="chip bg-paper font-mono text-[11px] text-muted ring-1 ring-inset ring-line">{{ $section->items->count() }} butir</span>
        </div>
        <div class="flex items-center gap-1.5">
            <a href="{{ route('checklist-items.create', ['section' => $section->id]) }}" class="btn btn-ghost btn-sm"><x-icon name="plus" class="size-3.5" /> Butir</a>
            <a href="{{ route('checklist-sections.edit', $section) }}" class="btn btn-ghost btn-sm"><x-icon name="edit" class="size-3.5" /> Edit Bagian</a>
            <form action="{{ route('checklist-sections.destroy', $section) }}" method="POST" class="inline" onsubmit="return confirm('Hapus bagian &quot;{{ $section->position }}. {{ $section->name }}&quot; beserta seluruh butir di dalamnya?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm text-red transition hover:bg-red-soft"><x-icon name="trash" class="size-3.5" /> Hapus Bagian</button>
            </form>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b border-line">
                    <th class="th w-24 !pl-5">No.</th>
                    <th class="th">Butir Pemeriksaan</th>
                    <th class="th w-28">Status</th>
                    <th class="th w-36 !pr-5"></th>
                </tr>
            </thead>
            <tbody class="checklist-sortable divide-y divide-line/60" data-section-id="{{ $section->id }}">
                @forelse ($section->items as $item)
                <tr draggable="true"
                    data-item-id="{{ $item->id }}"
                    class="checklist-row cursor-grab transition-colors hover:bg-surface active:cursor-grabbing {{ $item->is_active ? '' : 'opacity-55' }}">
                    <td class="px-4 py-3 align-top !pl-5">
                        <div class="flex items-center gap-2">
                            <span class="drag-handle text-faint hover:text-ink" title="Seret untuk mengubah urutan nomor" aria-hidden="true">
                                <svg class="size-4" viewBox="0 0 16 16" fill="currentColor">
                                    <circle cx="5" cy="4" r="1.2"/><circle cx="11" cy="4" r="1.2"/>
                                    <circle cx="5" cy="8" r="1.2"/><circle cx="11" cy="8" r="1.2"/>
                                    <circle cx="5" cy="12" r="1.2"/><circle cx="11" cy="12" r="1.2"/>
                                </svg>
                            </span>
                            <span class="item-number font-mono text-xs font-semibold text-brand">{{ $item->number }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        @if ($item->group_label)
                        <p class="mb-0.5 text-[11px] font-bold uppercase tracking-wide text-faint">{{ $item->group_label }}</p>
                        @endif
                        <p class="leading-relaxed text-ink">{{ $item->content }}</p>
                    </td>
                    <td class="px-4 py-3 align-top">
                        <span class="{{ $item->is_active ? 'badge-on' : 'badge-off' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 text-right align-top !pr-5">
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('checklist-items.edit', $item) }}" class="btn btn-ghost btn-sm"><x-icon name="edit" class="size-3.5" /> Edit</a>
                            <form action="{{ route('checklist-items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus butir pemeriksaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm text-red transition hover:bg-red-soft"><x-icon name="trash" class="size-3.5" /> Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-5"><x-empty-state text="Belum ada butir pada bagian ini." /></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endforeach

<script>
    (() => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const reorderUrl = @json(route('checklist-items.reorder'));

        document.querySelectorAll('.checklist-sortable').forEach(tbody => {
            let draggedRow = null;

            const clearIndicators = () => {
                tbody.querySelectorAll('.checklist-row').forEach(row => {
                    row.classList.remove('border-t-2', 'border-b-2', '!border-brand', 'bg-blue-soft/40');
                });
            };

            tbody.addEventListener('dragstart', (e) => {
                const row = e.target.closest('.checklist-row');
                if (!row) return;
                draggedRow = row;
                row.classList.add('opacity-50');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', row.dataset.itemId || '');
            });

            tbody.addEventListener('dragover', (e) => {
                if (!draggedRow) return;
                const targetRow = e.target.closest('.checklist-row');
                if (!targetRow || targetRow === draggedRow || targetRow.parentElement !== tbody) return;

                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                clearIndicators();

                const rect = targetRow.getBoundingClientRect();
                const insertBefore = (e.clientY - rect.top) < (rect.height / 2);
                targetRow.classList.add(insertBefore ? 'border-t-2' : 'border-b-2', '!border-brand', 'bg-blue-soft/40');
            });

            tbody.addEventListener('drop', async (e) => {
                if (!draggedRow) return;
                const targetRow = e.target.closest('.checklist-row');
                if (!targetRow || targetRow === draggedRow || targetRow.parentElement !== tbody) return;

                e.preventDefault();
                const rect = targetRow.getBoundingClientRect();
                const insertBefore = (e.clientY - rect.top) < (rect.height / 2);

                if (insertBefore) {
                    tbody.insertBefore(draggedRow, targetRow);
                } else {
                    tbody.insertBefore(draggedRow, targetRow.nextSibling);
                }

                clearIndicators();

                const sectionId = tbody.dataset.sectionId;
                const itemIds = Array.from(tbody.querySelectorAll('.checklist-row')).map(r => Number(r.dataset.itemId));

                try {
                    const res = await fetch(reorderUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            section_id: Number(sectionId),
                            item_ids: itemIds,
                        }),
                    });

                    if (res.ok) {
                        const data = await res.json();
                        if (data.numbers) {
                            tbody.querySelectorAll('.checklist-row').forEach(r => {
                                const id = r.dataset.itemId;
                                const numEl = r.querySelector('.item-number');
                                if (numEl && data.numbers[id] !== undefined) {
                                    numEl.textContent = data.numbers[id];
                                }
                            });
                        }
                    }
                } catch (err) {
                    console.error('Gagal menyimpan urutan butir:', err);
                }
            });

            tbody.addEventListener('dragend', () => {
                if (draggedRow) {
                    draggedRow.classList.remove('opacity-50');
                    draggedRow = null;
                }
                clearIndicators();
            });
        });
    })();
</script>
@endsection