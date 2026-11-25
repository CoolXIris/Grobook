@props(['name', 'label', 'required' => false, 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-[13px] font-semibold text-ink">
        {{ $label }} @if ($required)<span class="text-red" aria-hidden="true">*</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="mt-1.5 flex items-center gap-1 text-xs font-medium text-red">
            <x-icon name="alert" class="size-3.5" /> {{ $message }}
        </p>
    @enderror
</div>