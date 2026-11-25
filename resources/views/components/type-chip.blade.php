@props(['type'])

<span {{ $attributes->merge(['class' => $type === \App\Enums\PublicationType::Arc ? 'badge-arc' : 'badge-nonarc']) }}>
    {{ $type->label() }}
</span>