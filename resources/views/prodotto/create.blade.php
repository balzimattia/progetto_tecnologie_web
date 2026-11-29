@push('script')
<script src="{{ asset('js/prodotti/prodotti_cu.js') }}"></script>
<script src="{{ asset('js/elementi/dropdown_bootstrap.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dropdown_menu.css') }}">
@endpush

@extends('layouts.app')

@section('content')
        <h1 style="font-size:24px; font-weight:bold; margin:24px 0; text-align: center">
            CREA NUOVO PRODOTTO
        </h1>

        <form method="POST" action="{{ route('prodotto.store') }}" enctype="multipart/form-data">
            @csrf

            <div style="display: flex; align-items: center; margin: 30px 0;">
                {{-- Foto --}}
                <div style="width: 40%; margin-left: 10%; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 20px;">
                    {{-- Input File --}}
                    <div style="width: 100%; display: flex; justify-content: center;">
                        <input type="file" name="foto" id="foto" accept="image/*"
                             style="@error('foto') border: 1px solid red; @enderror">
                    </div>

                    {{-- Anteprima foto --}}
                    <div style="display: none; align-items: center; gap: 10px;" id="preview">
                        <img id="immagine" src="" alt="Anteprima immagine"
                             style="max-width: 100%; max-height: 350px; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                        <button type="button" id="removeFoto"
                                style="padding: 6px 15px; background: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">
                            Rimuovi foto
                        </button>
                    </div>

                    @error('foto')
                        <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>


                <div style="flex: 1; margin-right: 5%; display: flex; flex-direction: column; gap: 15px;">
                    {{-- Nome --}}
                    <div>
                        <input type="text" name="nome" id="nome" value="{{ old('nome') }}"
                               placeholder="Inserisci nome prodotto..."
                               autocomplete="off"
                               style="width: 100%; border: none; border-bottom: 2px solid #e5e7eb; font-size: 28px; font-weight: bold; padding: 5px 0;
                               outline: none; @error('nome') border-bottom-color: red; @enderror">
                        @error('nome')
                            <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Descrizione --}}
                    <div style="margin-top: 15px;">
                        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Descrizione</h2>
                        <textarea name="descrizione" id="descrizione" rows="8"
                                  placeholder="Inserisci la descrizione del prodotto..."
                                  style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; resize: vertical; outline: none;
                                  @error('descrizione') border-color: red; @enderror">{{ old('descrizione') }}</textarea>
                        @error('descrizione')
                        <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tipo --}}
                    <div class="dropdown" style="margin-bottom:20px; width: 20%; min-width: 200px">
                        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Tipo di prodotto</h2>

                        <div id="dropdown_tipo" style="display: block">
                            <button type="button"
                                    class="dropdown-toggle"
                                    style="width: 100%; padding:6px; border:1px solid #aaa; border-radius:4px;
                                    background:white; text-align:left; @error('tipo_prodotto') border: 1px solid red; @enderror">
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
                                <li><hr class="dropdown-divider"></li>
                                @endforeach
                                <li><a href="#" id="altro" class="dropdown-item" style="display:block; padding: 6px;">
                                        Altro...
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div style="display: flex; gap: 10px; width: 100%; min-width: 270px">
                            <input type="hidden" id="tipo_prodotto" name="tipo_prodotto" value="" placeholder="Inserisci nuovo tipo..."
                                   style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;" autocomplete="off">
                            <button type="button" id="annulla_altro"
                                    style="display: none; padding:8px 12px;">
                                        Annulla
                            </button>
                        </div>
                        @error('tipo_prodotto')
                        <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>


            <div style="margin: 0 15%; border-top: 1px solid #e5e7eb;">
                <div style="display: flex; gap: 20%; justify-content: center; height: auto; min-height: 40px; margin-top: 20px">
                    {{-- Note tecniche --}}
                    <div style="flex: 1">
                        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px; text-align: center">Note tecniche</h2>
                        <textarea name="note_tecniche" id="note_tecniche" rows="6"
                                  style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;
                                  @error('note_tecniche') border-color: red; @enderror">{{ old('note_tecniche') }}</textarea>
                        @error('note_tecniche')
                        <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Modalità installazione --}}
                    <div style="flex: 1;">
                        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px; text-align: center">Modalità di installazione</h2>
                        <textarea name="modalita_installazione" id="modalita_installazione" rows="6"
                                  style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;
                                  @error('modalita_installazione') border-color: red; @enderror">{{ old('modalita_installazione') }}</textarea>
                        @error('modalita_installazione')
                        <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>


            <div style="display:flex; justify-content: center; gap: 50px; margin-top:40px;">
                <x-back-button data-route="{{ route('prodotto.index') }}">
                    {{ __('Annulla') }}
                </x-back-button>

                <x-primary-button type="submit">
                    {{ __('Conferma') }}
                </x-primary-button>
            </div>

        </form>
@endsection



<style>
    #annulla_altro {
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

    #annulla_altro:hover {
        background-color: #FF0000;
    }

    #annulla_altro:active {
        background-color: #111827;
    }

    #annulla_altro:active:hover {
        background-color: #374151;
    }

    #annulla_altro:focus {
        box-shadow: 0 0 0 2px #6366f1, 0 0 0 4px white;
    }

    #annulla_altro:focus:not(:focus-visible) {
        box-shadow: none;
    }
</style>
