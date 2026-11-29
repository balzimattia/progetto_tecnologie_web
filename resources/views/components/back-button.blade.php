<script src="{{ asset('js/components/back-button.js') }}"></script>

<button type="button" id="back-button-comp" {{ $attributes->merge(['class' => 'back-button']) }}>
    {{ $slot }}
</button>

<style>
    .back-button {
        display: inline-flex;
        align-items: center;
        padding: 8px 16px;
        background-color: #1f2937;
        border: 1px solid transparent;
        border-radius: 0.375rem;
        font-weight: 600;
        font-size: 12px;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        transition: all 150ms ease-in-out;
        outline: none;
    }

    .back-button:hover {
        background-color: #FF0000;
    }

    .back-button:active {
        background-color: #111827;
    }

    .back-button:active:hover {
        background-color: #374151;
    }

    .back-button:focus {
        box-shadow: 0 0 0 2px #6366f1, 0 0 0 4px white;
    }

    .back-button:focus:not(:focus-visible) {
        box-shadow: none;
    }
</style>



