<script src="{{ asset('js/elementi/navigation.js') }}?v={{ time() }}"></script>

<link rel="stylesheet" href="{{ asset('css/navigation.css') }}?v={{ time() }}">

<nav class="navbar navbar-expand-lg navbar-light bg-light" style="background:white; border-bottom:1px solid #ddd; position: sticky; top: 0; z-index: 2000;">
    <div class="container-fluid" style="width:100%; padding:0 16px;">

        <!-- per centrare le scritte deve esse 1fr auto 1fr -->
        <div style="display:grid;
        grid-template-columns: 1fr auto 1fr;
        align-items:center;
        width:100%;
        min-height:55px;
        position:relative;">

            <!-- Logo -->
            <div style="grid-column: 1; display:flex; align-items:center; justify-self: start; margin-right: 15px">
                <a href="{{ route('home') }}" style="display:flex;">
                    <img src="{{ asset('img/logo_parziale.png') }}" alt="Logo" style="height:50px; width:auto;">
                </a>
            </div>

            <div style="grid-column: 2; flex:1; display:flex; justify-self:center; gap:40px; white-space:nowrap">
                <!-- Link prodotti-->
                <div class="navbar-nav" style="display:flex; align-items:center;">
                    <a class="nav-link" href="{{ route('prodotto.index') }}" style="font-weight: bold; font-size: large;">
                        CATALOGO PRODOTTI
                    </a>
                </div>

                <!-- Link centri -->
                @can('accessCentriAssistenza')
                    <div class="navbar-nav" style="display:flex; align-items:center;">
                        <a class="nav-link" href="{{ route('centro_assistenza.index') }}" style="font-weight: bold; font-size: large">
                            CENTRI ASSISTENZA
                        </a>
                    </div>
                @endcan
            </div>

            <!-- Blocco per fare stare a destra accedi -->
            <div style="grid-column: 3; display:flex; align-items:center; margin-left:15px; gap:24px; justify-self: end;">

                <!-- User dropdown -->
                <div style="display:flex; align-items:center;">
                    <div style="position:relative;">
                        <div class="navbar-nav" id="accesso" style="max-width: 125px; white-space: nowrap; transform: none">
                            <a class="nav-link" style="font-weight: bold; font-size: large; cursor: pointer">
                                <div style="display: flex; gap: 5px; border-left: 2px solid; padding-left: 10px;">
                                    <div style="rotate: 90deg">▼</div>
                                    @if(Auth::user()) <div> {{ Str::limit(Auth::user()->nome_cognome, 7) }} </div>
                                    @else <div> ACCEDI</div>
                                    @endif
                                </div>
                            </a>
                        </div>

                        <!-- menu accesso/logout e pulsanti -->
                        <div id="navmenu" class="side-menu" style="">
                            @guest
                                @include('auth.login')
                            @endguest

                            @auth
                                @can('isAdmin')
                                    <a class="gestione" href="{{ route('profile.gestione') }}">
                                        <i class="fa-solid fa-user-gear"></i> GESTIONE UTENTI
                                    </a>

                                    <a class="gestione" href="{{ route('prodotto.index') }}">
                                        <i class="fa-solid fa-barcode"></i> GESTIONE PRODOTTI
                                    </a>

                                    <a class="gestione" href="{{ route('centro_assistenza.index') }}">
                                        <i class="fa-solid fa-store"></i> GESTIONE CENTRI
                                    </a>
                                @endcan

                                @can('isStaff')
                                        <a class="gestione" href="{{ route('prodotto.index') }}">
                                            <i class="fa-solid fa-barcode"></i> GESTIONE PRODOTTI
                                        </a>
                                @endcan



                                <form method="POST" action="{{ route('logout') }}" id="logoutFormDesktop" style="text-align: center; margin-top: auto; margin-bottom: 10px;">
                                    @csrf
                                    <button type="submit" style="
                                            display:inline-flex;
                                            align-items:center;
                                            padding:8px 16px;
                                            background-color:#e60000;
                                            border:1px solid transparent;
                                            border-radius:0.375rem;
                                            font-weight:600;
                                            font-size:12px;
                                            color:white;
                                            ">
                                        LOGOUT
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>



<style>
    .gestione{
        padding:8px 16px;
        border-radius: 5px;
        text-align: center;
        border: 2px solid blue;
        font-weight: 400;
        font-size: 20px;
        margin-bottom: 20px;
        background: white;
        text-decoration: none;
        color: black;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .gestione:hover{
        color: white;
        background: blue;
        transition: 0.3s;
    }
</style>
