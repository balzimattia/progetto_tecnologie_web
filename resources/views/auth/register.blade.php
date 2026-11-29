@push('script')
<script src="{{ asset('js/users/user_register.js') }}"></script>
<script src="{{ asset('js/elementi/dropdown_bootstrap.js') }}"></script>
<script src="{{ asset('js/elementi/calendar_bootstrap.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dropdown_menu.css') }}">
@endpush

@extends('layouts.base')
@section('base')
    <div style="margin-top: 50px">
<x-guest-layout>
    <h1 style="font-size:24px; font-weight:bold; margin:24px 0; text-align: center">CREA NUOVO UTENTE</h1>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Nome -->
    <div style="margin-bottom:12px;">
        <x-input-label for="nome_cognome" :value="__('Nome e Cognome')" />
        <x-text-input id="nome_cognome" type="text" name="nome_cognome"
                      :value="old('nome_cognome')" autocomplete="off"/>
        <x-input-error :messages="$errors->get('nome_cognome')" />
    </div>

    <!-- Data di nascita -->
    <div id="data_nascita_calendar" style="display:none; margin-bottom:12px;">
        <x-input-label for="data_di_nascita_v" :value="__('Data di nascita')" />

        <div>
            <x-text-input  id="data_di_nascita_v" name="data_di_nascita_v"
                   placeholder="gg/mm/yyyy"
                   value="{{ old('data_di_nascita_v') }}"
                   autocomplete="off"/>
        </div>

        <input type="hidden" name="data_di_nascita" id="data_di_nascita" value="{{ old('data_di_nascita') }}">
        <x-input-error :messages="$errors->get('data_di_nascita')" />
    </div>


    <!-- Ruolo -->
    <div id="ruolo-dropdown" class="dropdown" style="margin-bottom:12px; position:relative;">
        <x-input-label :value="__('Ruolo')" />

        <button type="button"
                class="dropdown-toggle"
                style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:left;">
            <span class="selected-text">Seleziona ruolo</span>
        </button>

        <ul class="dropdown-menu"
            style="list-style:none; padding:0; margin:0;
                   position:absolute; top: 100%; left: 0; width:100%; background:white;
                   border:1px solid #aaa; z-index:10; border-radius: 4px;">
            <li><a href="#" class="dropdown-item" data-id="2" style="display:block; padding:6px;">Tecnico centro assistenza</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a href="#" class="dropdown-item" data-id="3" style="display:block; padding:6px;">Staff tecnico</a></li>
        </ul>

        <input type="hidden" value="{{ old('ruolo') }}" name="ruolo">
        <x-input-error :messages="$errors->get('ruolo')" />
    </div>


    <!-- Centro assistenza -->
    <div id="centro-dropdown" class="dropdown" style="display:none; margin-bottom:12px; position:relative;">
        <x-input-label :value="__('Centro assistenza')" />

        <button type="button"
                class="dropdown-toggle"
                style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:left;">
            <span class="selected-text">Seleziona centro</span>
        </button>

        <ul class="dropdown-menu"
            style="list-style:none; padding:0; margin:0;
                   position:absolute; top: 100%; left: 0; width:100%; background:white;
                   border:1px solid #aaa; z-index:10; border-radius: 4px;">
            @foreach($centri as $centro)
                <li><a href="#" class="dropdown-item" data-id="{{ $centro->id }}"
                       style="display:block; padding:6px;">
                        {{ $centro->nome }} - {{ $centro->indirizzo }}
                    </a>
                </li>
                @if(!$loop->last) <li><hr class="dropdown-divider"></li>@endif
            @endforeach
        </ul>

        <input type="hidden" name="centro_assistenza_id" value="{{ old('centro_assistenza_id') }}">
        <x-input-error :messages="$errors->get('centro_assistenza_id')" />
    </div>


    {{-- Tipo prodotto --}}
    <div class="dropdown" style="margin-bottom:20px; display: none" id="tipo_prodotto">
        <label style="display:block; font-weight:600; margin-bottom:6px;">
            Tipo prodotto
        </label>

        <button type="button"
                class="dropdown-toggle"
                style="width:100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                       background:white; text-align:left;">
            <span class="selected-text">Seleziona tipologia</span>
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
        <input type="hidden" id="tipo_prodotto" name="tipo_prodotto" value="{{ old('tipo_prodotto') }}">
        <x-input-error :messages="$errors->get('tipo_prodotto')" />
    </div>


    <!-- Specializzazione -->
    <div id="specializzazione-drop" style="display:none; margin-bottom:12px;">
        <x-input-label for="specializzazione" :value="__('Specializzazione')" />
        <x-text-input id="specializzazione" type="text" name="specializzazione"
                      :value="old('specializzazione')" autocomplete="off"/>
        <x-input-error :messages="$errors->get('specializzazione')" />
    </div>


    <!-- Username -->
    <div style="margin-bottom:12px;">
        <x-input-label for="username" :value="__('Username')" />
        <x-text-input id="username" type="text" name="username"
                      :value="old('username')" autocomplete="off"/>
        <x-input-error :messages="$errors->get('username')" />
    </div>


    <!-- Password -->
    <div style="margin-bottom:12px;">
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password" type="password" name="password"
                      autocomplete="off"/>
        <x-input-error :messages="$errors->get('password')" />
    </div>


    <!-- Confirm Password -->
    <div style="margin-bottom:12px;">
        <x-input-label for="password_confirmation" :value="__('Conferma Password')" />
        <x-text-input id="password_confirmation" type="password" name="password_confirmation"
                      autocomplete="off"/>
        <x-input-error :messages="$errors->get('password_confirmation')" />
    </div>


    <!-- Pulsanti -->
    <div style="display:flex; justify-content:space-between; margin-top:12px;">
        <x-back-button data-route="{{ route('profile.gestione') }}" >
            {{__('Annulla')}}
        </x-back-button>

        <x-primary-button type="submit">
            {{ __('Conferma') }}
        </x-primary-button>
    </div>

</form>
</x-guest-layout>
    </div>

@endsection
