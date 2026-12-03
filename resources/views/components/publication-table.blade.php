@props(['publications', 'emptyText' => 'Belum ada publikasi.'])

<div class="card reveal overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="border-b border-line bg-surface">
            <tr>
                <th class="th">Judul</th>
                <th class="th">Tipe</th>
                <th class="th">Pembuat / Tim</th>
                <th class="th">Rilis</th>
                <th class="th">Status</th>
                <th class="th"><span class="sr-only">Detail</span></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line/70">
            @forelse ($publications as $publication)
                <tr class="group transition-colors hover:bg-blue-soft/40" data-search="{{ mb_strtolower($publication->title.' '.$publication->number.' '.$publication->user->name.' '.$publication->team->name) }}">
                    <td class="max-w-md px-4 py-3.5">
                        <p class="font-semibold text-ink transition-colors group-hover:text-brand-deep">{{ $publication->title }}</p>
                        <p class="mt-0.5 font-mono text-[11px] text-faint">{{ $publication->number }}</p>
                    </td>
                    <td class="px-4 py-3.5"><x-type-chip :type="$publication->type" /></td>
                    <td class="px-4 py-3.5">
                        <p class="font-medium text-ink">{{ $publication->user->name }}</p>
                        <p class="text-xs text-muted">{{ $publication->team->name }}</p>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs text-muted">{{ $publication->release_date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3.5"><x-status-badge :status="$publication->status" /></td>
                    <td class="px-4 py-3.5 text-right">
                        <a href="{{ route('publications.show', $publication) }}"
                           class="inline-flex size-8 items-center justify-center rounded-full border border-line text-muted transition-all group-hover:border-brand group-hover:bg-brand group-hover:text-white"
                           aria-label="Detail {{ $publication->title }}">
                            <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><x-empty-state :text="$emptyText" /></td></tr>
            @endforelse
            <tr data-search-empty class="hidden"><td colspan="6"><x-empty-state text="Tidak ada hasil yang cocok dengan pencarian Anda." /></td></tr>
        </tbody>
    </table>
</div>

@if ($publications instanceof \Illuminate\Pagination\AbstractPaginator && $publications->hasPages())
    <div class="mt-4">{{ $publications->links() }}</div>
@endif