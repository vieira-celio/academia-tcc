@props(['value'])

<label {{ $attributes->merge(['class' => 'text-white rounded']) }}>
    {{ $value ?? $slot }}
</label>
