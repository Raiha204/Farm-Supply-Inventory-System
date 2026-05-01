@props(['value'])

<label {{ $attributes->merge(['class' => 'farm-label']) }}>
    {{ $value ?? $slot }}
</label>
