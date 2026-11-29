@push('script')
    <script src="{{ asset('js/prodotti/prodotto_show.js') }}"></script>
    <script src="{{ asset('js/prodotti/live_search_ajax.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/btn-section.css') }}">
@endpush

@extends('layouts.app')

@section('content')
        <div style="display: flex; align-items: center; margin: 30px 0;">
            {{-- Foto --}}
            <div style="width: 40%; max-height: 400px; margin-left: 10%; display: flex; justify-content: center; align-items: center;">
                <img src="{{ asset('storage/img/prodotti/'.$product->foto) }}"
                     alt="Foto non disponibile"
                     style="height:auto; width: auto; max-height: 400px">
            </div>

            <div style="flex: 1; margin-right: 5%;">
                {{-- Nome --}}
                <h1 style="text-align: left; font-size:28px; font-weight:bold; margin: 0">
                    {{ $product->nome }}
                </h1>

                {{-- Descrizione --}}
                <h2 style="font-size:18px; font-weight:bold; text-align: left; margin-top: 30px">
                    Descrizione
                </h2>
                <p style="margin-top: 0; white-space: pre-line">{{ $product->descrizione }}</p>
            </div>
        </div>


        <div style="margin: 0 15%; border-top: 1px solid #e5e7eb;">
            <div style="display: flex; gap: 20%; justify-content: center; height: auto; min-height: 40px">
                {{-- Note tecniche --}}
                <button id="btn-note" class="btn-section selected">
                    Note tecniche
                </button>

                {{-- Modalità installazione --}}
                <button id="btn-installazione" class="btn-section">
                    Modalità di installazione
                </button>
            </div>

            <div style="margin-top: 20px;">
                <p id="note" style="white-space: pre-line;">{{ $product->note_tecniche }}</p>
                <p id="installazione" style="display: none; white-space: pre-line;">{{ $product->modalita_installazione }}</p>
            </div>
        </div>

        <!-- lista malfunzionamenti -->
        @include('malfunzionamento.index')
@endsection
