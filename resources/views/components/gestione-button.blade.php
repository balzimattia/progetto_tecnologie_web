<a type="button"
        {{ $attributes->merge([
        'style' => '
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 18px 24px;
                border-radius: 14px;
                font-size: 18px;
                font-weight: 600;
                text-decoration: none;
                transition: all .25s ease;
                border: none;
                cursor: pointer;
                background: #41AB5D;
                color: white;
                box-shadow: 0 8px 20px rgba(65,171,93,.3);
        ']) }}
    >

    {{ $slot }}
</a>

<style>
    .primary:hover {
        transform: translateY(-4px);
    }
    .secondary {
        background: white !important;
        color: #333 !important;
        border: 2px solid #41AB5D !important;
    }
    .secondary:hover {
        background: #41AB5D !important;
        color: white !important;
    }

    /* Stile per quando il dropdown è aperto */
    .dropdown.is-open .dropdown-toggle {
        border-bottom-left-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
        border-bottom: none !important;
    }
</style>
