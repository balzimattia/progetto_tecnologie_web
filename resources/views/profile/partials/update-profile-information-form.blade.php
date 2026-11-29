@push('script')
<script src="{{ asset('js/users/user_register.js') }}"></script>
<script src="{{ asset('js/elementi/dropdown_bootstrap.js') }}"></script>
<script src="{{ asset('js/elementi/calendar_bootstrap.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dropdown_menu.css') }}">
@endpush

<section>
    <header style="margin-bottom: 15px;">
        <h2 style="font-size: 18px; font-weight: 500; color: #111827;">
            {{ __('Username') }}: {{ $user->username }}
        </h2>

        <p style="font-size: 14px; color: #4b5563; margin-top: 4px;">
            {{ __("Aggiorna i dati dell'utente.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update', $user->id) }}">
        @csrf
        @method('patch')

        <!-- Nome -->
        <div style="margin-top: 8px;">
            <x-input-label for="nome_cognome" :value="__('Nome e Cognome')" />
            <x-text-input id="nome_cognome" name="nome_cognome" type="text" :value="old('nome_cognome', $user->nome_cognome)"
                autocomplete="off"/>
            <x-input-error :messages="$errors->get('nome_cognome')" />
        </div>

        <!-- Data di nascita -->
        <div id="data_nascita_calendar" style="display:none; margin-top:8px; width:100%;">
            <x-input-label for="data_di_nascita_v" :value="__('Data di nascita')" />
            <x-text-input id="data_di_nascita_v" name="data_di_nascita_v" placeholder="gg/mm/yyyy"
                value="{{ old('data_di_nascita_v', $user->data_di_nascita ? \Carbon\Carbon::parse($user->data_di_nascita)->format('d/m/Y') : '') }}"
                autocomplete="off" class="form-control" />
            <input type="hidden" name="data_di_nascita" id="data_di_nascita"
                   value="{{ old('data_di_nascita', $user->data_di_nascita) }}">
            <x-input-error :messages="$errors->get('data_di_nascita')" />
        </div>

        <!-- Ruolo -->
        <div id="ruolo-dropdown" class="dropdown" style="margin-top:8px; width:100%;">
            <x-input-label :value="__('Ruolo')" />
            <button type="button" class="btn dropdown-toggle" style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:left;">
                <span class="selected-text">
                    @if($user->ruolo == 2) Tecnico centro assistenza
                    @elseif($user->ruolo == 3) Staff tecnico
                    @else Seleziona Ruolo
                    @endif
                </span>
            </button>

            <ul class="dropdown-menu" style="list-style:none; padding:0; margin:0;
                   position:absolute; top: 100%; left: 0; width:100%; background:white;
                   border:1px solid #aaa; z-index:10; border-radius: 4px;">
                <li><a href="#" class="dropdown-item" data-id="2" style="display:block; padding:6px; ">Tecnico centro assistenza</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a href="#" class="dropdown-item" data-id="3" style="display:block; padding:6px; ">Staff tecnico</a></li>
            </ul>

            <input type="hidden" name="ruolo" value="{{ old('ruolo', $user->ruolo) }}">
            <x-input-error :messages="$errors->get('ruolo')" />
        </div>

        <!-- Centro assistenza -->
        <div id="centro-dropdown" class="dropdown" style="display:none; margin-top:8px; width:100%;">
            <x-input-label :value="__('Centro assistenza')" />
            <button type="button" class="btn dropdown-toggle" style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:left;">
                <span class="selected-text">
                    @if($user->ruolo == 2)
                        {{ $user->centro->nome }}
                    @else Seleziona centro
                    @endif
                </span>
            </button>

            <ul class="dropdown-menu" style="list-style:none; padding:0; margin:0;
                   position:absolute; top: 100%; left: 0; width:100%; background:white;
                   border:1px solid #aaa; z-index:10; border-radius: 4px;">
                @foreach($centri as $centro)
                    <li>
                        <a href="#" class="dropdown-item" data-id="{{ $centro->id }}" style="display:block; padding:6px; ">
                            {{ $centro->nome }} - {{ $centro->indirizzo }}
                        </a>
                    </li>
                    @if(!$loop->last) <li><hr class="dropdown-divider"></li>@endif
                @endforeach
            </ul>

            <input type="hidden" name="centro_assistenza_id"
                   value="{{ old('centro_assistenza_id', $user->centro_assistenza_id) }}">
            <x-input-error :messages="$errors->get('centro_assistenza_id')" />
        </div>


        {{-- Tipo prodotto --}}
        <div class="dropdown" style="margin-top:8px; width: 100%; display: none" id="tipo_prodotto">
            <x-input-label :value="__('Tipo prodotto')" />

            <button type="button"
                    class="dropdown-toggle"
                    style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:left;">
                <span class="selected-text">
                    @if($user->ruolo == 3)
                        {{ $user->tipo_prodotto }}
                    @else Seleziona tipo
                    @endif
                </span>
            </button>

            <ul class="dropdown-menu"
                style="list-style:none; padding:0; margin:0;
                   position:absolute; top: 100%; left: 0; width:100%; background:white;
                   border:1px solid #aaa; z-index:10; border-radius: 4px;">
                @foreach($tipo_prodotti as $tipo)
                    <li><a href="#" class="dropdown-item" data-id="{{ $tipo->tipo }}"
                           style="display:block; padding:6px;">
                            {{ $tipo->tipo }}
                        </a>
                    </li>
                    @if(!$loop->last) <li><hr class="dropdown-divider"></li>@endif
                @endforeach
            </ul>
            <input type="hidden" id="tipo_prodotto" name="tipo_prodotto" value="{{ old('tipo_prodotto', $user->tipo_prodotto) }}">
            <x-input-error :messages="$errors->get('tipo_prodotto')" />
        </div>


        <!-- Specializzazione -->
        <div id="specializzazione-drop" style="display:none; margin-top:8px; width:100%;">
            <x-input-label for="specializzazione" :value="__('Specializzazione')" />
            <x-text-input id="specializzazione" name="specializzazione" type="text" :value="old('specializzazione', $user->specializzazione)"
                autocomplete="off" />
            <x-input-error :messages="$errors->get('specializzazione')" />
        </div>

        <!-- Username -->
        <div style="margin-top:8px;">
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" name="username" type="text" :value="old('username', $user->username)" autocomplete="off"/>
            <x-input-error :messages="$errors->get('username')" />
        </div>

        <!-- Azioni -->
        <div style="display:flex; align-items:center; gap:10px; margin-top:12px;">
            <x-primary-button type="submit">
                {{ __('Salva') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p id="profile-saved" style="font-size:14px; color:#4b5563;">
                    {{ __('Salvato.') }}
                </p>
            @endif
        </div>

    </form>
</section>

