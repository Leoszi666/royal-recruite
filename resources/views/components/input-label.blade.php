@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-label text-label-sm uppercase text-on-surface-variant']) }}>
    {{ $value ?? $slot }}
</label>
