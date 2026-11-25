@props(['status'])

<span {{ $attributes->merge(['class' => $status->badgeClasses()]) }}>
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $status->label() }}
</span>