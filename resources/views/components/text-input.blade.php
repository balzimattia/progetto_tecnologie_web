@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['style' => 'width:100%; padding:6px; border:1px solid #ccc;
border-radius:4px; box-shadow:0 1px 2px rgba(0,0,0,0.05);']) }}>
