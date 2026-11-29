    @extends('layouts.base')
    @section('base')

            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header style="background:white; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
                    <div style=" margin:0 auto; padding:24px 16px;">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main style="flex-grow: 1">
                @yield('content')
            </main>

            <footer class="footer" style="
                background:#1f2937;
                color:white;
                padding:10px 0;
                margin-top:20px;
                height:auto;
                min-height:100px;">

                <div style="display: flex; flex-direction: column; align-items: center">
                    <div style="
                        margin:0 auto;
                        max-width:1280px;
                        padding:0 16px;
                        display:flex;
                        flex-direction:row;
                        justify-content:center;
                        align-items:center;
                        text-align:center;
                        gap:50px;">

                        <div>
                            <img src="{{ asset('img/logo_azienda.png') }}" style="width: auto; height: 50px">
                        </div>

                        <div style="font-size: 14px; margin: 0; line-height: 1.5">
                            <p style="margin:0">
                                &copy; {{ date('Y') }} ElettroService
                            </p>
                            <div>P.IVA: 12345678901</div>
                            <div>Via brecce bianche 12, ANCONA</div>
                            <div>Orari: da lunedì a venerdì 8:00 - 19:00</div>
                        </div>

                        <!-- Info contatti -->
                        <div style="font-size:14px; line-height:1.5">
                            <h3 style="
                            font-size:16px;
                            font-weight:600">
                                Contatti:
                            </h3>
                            <div>Tel:
                                <a href="tel:+390123456789" style="color:white">+39 0123 456789</a>
                            </div>
                            <div>Email:
                                <a href="mailto:info@elettroservice.it" style="color:white">info@elettroservice.it</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ asset('documentazione_tweb.pdf') }}" target="_blank"
                       style="display:flex; align-items:center; justify-content:center;
                              text-decoration:none; color:black; border-radius:4px;
                              background: #ffcc00; width:150px; height:40px; margin-top: 30px;">
                        Documentazione
                    </a>
                </div>
            </footer>

    @endsection
