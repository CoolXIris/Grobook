@if (session('success'))
    <div class="flash mb-5 flex items-start gap-3 rounded-xl border border-green/25 bg-green-soft px-4 py-3 text-sm text-green shadow-card">
        <x-icon name="check-circle" class="mt-0.5 size-4.5 shrink-0" />
        <span class="flex-1 font-medium">{{ session('success') }}</span>
        <button type="button" data-flash-close class="rounded p-0.5 opacity-60 transition hover:opacity-100" aria-label="Tutup pesan">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div class="flash mb-5 flex items-start gap-3 rounded-xl border border-red/25 bg-red-soft px-4 py-3 text-sm text-red shadow-card">
        <x-icon name="alert" class="mt-0.5 size-4.5 shrink-0" />
        <span class="flex-1 font-medium">{{ session('error') }}</span>
        <button type="button" data-flash-close class="rounded p-0.5 opacity-60 transition hover:opacity-100" aria-label="Tutup pesan">
            <x-icon name="x" class="size-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="flash mb-5 rounded-xl border border-red/25 bg-red-soft px-4 py-3 text-sm text-red shadow-card">
        <div class="flex items-start gap-3">
            <x-icon name="alert" class="mt-0.5 size-4.5 shrink-0" />
            <div class="flex-1">
                <p class="font-bold">Periksa kembali isian Anda:</p>
                <ul class="mt-1 list-inside list-disc space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" data-flash-close class="rounded p-0.5 opacity-60 transition hover:opacity-100" aria-label="Tutup pesan">
                <x-icon name="x" class="size-4" />
            </button>
        </div>
    </div>
@endif