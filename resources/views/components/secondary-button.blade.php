<link rel="stylesheet" href="{{ asset('css/animated_hover_button.css') }}">
<button type="button" class="secondary-button"
        {{ $attributes->merge([
        'style' => '
                display:inline-flex;
                align-items:center;
                font-weight:600; /* font-semibold */
                font-size:12px; /* text-xs */
                color:black; /* text-black */
                text-transform:uppercase; /* uppercase */
                letter-spacing:0.05em; /* tracking-widest */
                outline:none;
                box-shadow: #000000 2px 2px 2px;
                ']) }}
        onmouseover="this.style.backgroundColor='#41AB5D'; this.style.boxShadow='none'"
        onmouseout="this.style.backgroundColor='#ffffff'; this.style.boxShadow='#000000 2px 2px 2px'"
        onmousedown="this.style.backgroundColor='#006d2c'; this.style.color='#ffffff'"
        onmouseup="this.style.backgroundColor='#41AB5D'; this.style.color='#000000'"
        onmouseleave="this.style.color='#000000'"
        onfocus="this.style.boxShadow='0 0 0 2px #6366f1, 0 0 0 4px white'"
        onblur="this.style.boxShadow='none'">

    {{ $slot }}
</button>


