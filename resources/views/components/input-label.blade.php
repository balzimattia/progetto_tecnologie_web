@props(['value'])

<label {{ $attributes->merge(['style' => 'display:block; font-weight:600; font-size:14px; color:#374151;']) }}>
    {{ $value ?? $slot }}
</label>
