@push('script')
    <script src="{{ asset('js/centri_assistenza/load_position_edit.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/maps_search_bar.css') }}">
@endpush


@extends('layouts.app')

@section('content')
    <h1 style="font-size:24px; font-weight:bold; margin:24px 0; text-align: center">MODIFICA CENTRO DI ASSISTENZA</h1>

    <form method="POST" action="{{ route('centro_assistenza.update', $centro->id) }}">
        @csrf
        @method('PUT')

        <div style="justify-items: center; align-items: center; display: flex; flex-direction: column">
            <!-- nome -->
            <div style="display: flex; margin: 25px 0; align-items: center;">
                <h2 style="margin: 0;">Nome:</h2>
                <div style="position: relative; display: flex; flex-direction: column; align-items: center; margin-left: 15px;">
                    <input type="text" name="nome" value="{{ $centro->nome }}" autocomplete="off" placeholder="Inserisci il nome..."
                           style="border: none; border-bottom: 2px solid black; outline: none; @error('nome') border-bottom-color: red; @enderror">
                    @error('nome')
                        <div style="position: absolute; top: 100%; color:red; font-size:12px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- telefono -->
            <div style="display: flex; margin: 25px 0; align-items: center;">
                <h2 style="margin: 0;">Telefono:</h2>
                <div style="position: relative; display: flex; flex-direction: column; align-items: center; margin-left: 15px;">
                    <input type="tel" name="telefono" pattern="^(\+39)?\s?0\d{1,4}\s?\d{5,10}$" placeholder="Inserisci il numero..."
                           value="{{ $centro->telefono }}" autocomplete="off" style="border: none; border-bottom: 2px solid black; outline: none;
                               @error('telefono') border-bottom-color: red; @enderror">
                    @error('telefono')
                        <div style="position: absolute; top: 100%; color:red; font-size:12px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- email -->
            <div style="display: flex; margin: 25px 0; align-items: center;">
                <h2 style="margin: 0;">Email:</h2>
                <div style="position: relative; display: flex; flex-direction: column; align-items: center; margin-left: 15px;">
                    <input type="email" name="email" value="{{ $centro->email }}" autocomplete="off" placeholder="Inserisci l'email..."
                           style="border: none; border-bottom: 2px solid black; outline: none; @error('email') border-bottom-color: red; @enderror">
                    @error('email')
                        <div style="position: absolute; top: 100%; color:red; font-size:12px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- barra di ricerca -->
            <div style="display: flex; margin: 25px 0; align-items: center;">
                <h2 style="white-space: nowrap; margin: 0;">Inserisci indirizzo:</h2>
                <div style="position: relative; display: flex; flex-direction: column; align-items: center; margin-left: 15px; width: 100%; max-width: 400px;">
                    <input value="{{ old('indirizzo', $centro->indirizzo) }}" id="autocomplete" placeholder="Cerca un indirizzo..." type="text" autocomplete="off" style="width: 100%;
                           @error('indirizzo') border-color: red; @enderror">
                    <div id="autocomplete-results"></div>
                    <input type="hidden" name="indirizzo" value="{{ old('indirizzo', $centro->indirizzo) }}">
                    @error('indirizzo')
                        <div style="position: absolute; top: 100%; color:red; font-size:12px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- posizione centro -->
            <div id="map" data-indirizzo="{{ old('indirizzo', $centro->indirizzo) }}"></div>


            <div style="display:flex; justify-content: center; gap: 50px; margin-top:40px;">
                <x-back-button data-route="{{ route('centro_assistenza.index') }}">
                    {{ __('Annulla') }}
                </x-back-button>

                <x-primary-button type="submit">
                    {{ __('Conferma') }}
                </x-primary-button>
            </div>

        </div>
    </form>
@endsection
