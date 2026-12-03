@props(['name' => 'file', 'required' => false, 'max' => '30 MB'])

<div class="dz" data-dropzone>
    <input type="file" name="{{ $name }}" id="{{ $name }}" accept="application/pdf" class="sr-only" @required($required)>
    <label for="{{ $name }}" class="block cursor-pointer">
        <span data-dz-idle class="flex flex-col items-center gap-2.5">
            <span class="icon-tile bg-blue-soft text-brand">
                <x-icon name="upload" class="size-5" />
            </span>
            <span class="text-sm font-semibold text-ink">Seret &amp; letakkan PDF di sini</span>
            <span class="text-xs text-muted">atau <span class="font-semibold text-brand">klik untuk memilih file</span> &middot; maks {{ $max }}</span>
        </span>
        <span data-dz-preview class="hidden flex-col items-center gap-1.5">
            <span class="icon-tile bg-green-soft text-green">
                <x-icon name="file" class="size-5" />
            </span>
            <span data-dz-name class="max-w-full truncate text-sm font-semibold text-ink"></span>
            <span data-dz-size class="font-mono text-xs text-muted"></span>
            <span class="text-xs text-muted">Klik atau seret file lain untuk mengganti</span>
        </span>
    </label>
</div>