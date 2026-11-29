@push('script')
    <script
        src="{{ asset('js/prodotti/prodotti_cu.js') }}">
    </script>
@endpush

@extends('layouts.app')

@section('content')

        <h1 style="font-size:24px; font-weight:bold; margin:24px 0; text-align: center">
            MODIFICA PRODOTTO
        </h1>

        <form method="post" action="{{ route('prodotto.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('put')

            <!-- per la request -->
            <input type="hidden" name="tipo_prodotto" value="{{ $product->tipo_prodotto }}">

            <div style="display: flex; align-items: center; margin: 30px 0;">
                {{-- Foto --}}
                <div style="width: 40%; margin-left: 10%; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 20px;">
                    {{-- Input File --}}
                    <div style="width: 100%; display: flex; justify-content: center;">
                        <input type="file" name="foto" id="foto" accept="image/*"
                               style="@error('foto') border: 1px solid red; @enderror">
                    </div>

                    {{-- Anteprima foto --}}
                    <div style="display: {{ $product->foto ? 'flex' : 'none' }}; align-items: center; gap: 10px;" id="preview">
                        <img id="immagine" src="{{ $product->foto ? asset('storage/img/prodotti/'.$product->foto) : "" }}" alt="Anteprima immagine"
                             style="max-width: 100%; max-height: 350px; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                        <button type="button" id="removeFoto"
                                style="padding: 6px 15px; background: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">
                            Rimuovi foto
                        </button>
                        <input name="remove_flag" id="remove_flag" type="hidden" value="false">
                    </div>

                    @error('foto')
                    <div style="color:red; font-size:13px; margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>


                <div style="flex: 1; margin-right: 5%; display: flex; flex-direction: column; gap: 15px;">
                    {{-- Nome --}}
                    <div>
                        <input type="text" name="nome" id="nome" value="{{ $product->nome }}"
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
                                  style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; resize: vertical; outline: none;">{{ $product->descrizione }}</textarea>
                    </div>
                </div>
            </div>


            <div style="margin: 0 15%; border-top: 1px solid #e5e7eb;">
                <div style="display: flex; gap: 20%; justify-content: center; height: auto; min-height: 40px; margin-top: 20px">
                    {{-- Note tecniche --}}
                    <div style="flex: 1">
                        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px; text-align: center">Note tecniche</h2>
                        <textarea name="note_tecniche" id="note_tecniche" rows="6"
                                  style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">{{ $product->note_tecniche  }}</textarea>
                    </div>

                    {{-- Modalità installazione --}}
                    <div style="flex: 1;">
                        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px; text-align: center">Modalità di installazione</h2>
                        <textarea name="modalita_installazione" id="modalita_installazione" rows="6"
                                  style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">{{ $product->modalita_installazione }}</textarea>
                    </div>
                </div>
            </div>


            <div style="display:flex; justify-content: center; gap: 50px; margin-top:30px;">
                <x-back-button data-route="{{ route('prodotto.index') }}">
                    {{ __('Annulla') }}
                </x-back-button>

                <x-primary-button type="submit">
                    {{ __('Conferma') }}
                </x-primary-button>
            </div>

        </form>
@endsection
