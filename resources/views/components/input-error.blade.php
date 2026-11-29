@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['style' => 'font-size: 14px; color: #dc2626; margin-top: 4px;']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
