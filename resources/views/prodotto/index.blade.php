@push('script')
    <script src="{{ asset('js/elementi/paginazione.js') }}"></script>
    <script src="{{ asset('js/prodotti/live_search_ajax.js') }}"></script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/double_sided_card.css') }}">
@endpush


@extends('layouts.app')

@section('content')

    <div style="display: flex; justify-content: center; align-items: center; position: relative;">
        <h1 style="font-size:28px; font-weight:800; margin:24px;">
            CATALOGO PRODOTTI
        </h1>

        @can('isAdmin')
            <a href="{{ route('prodotto.create') }}" class="create-btn">
                CREA
                <i class="fa-solid fa-plus" style="color: black"></i>
            </a>
        @endcan
    </div>

    <!-- Barra di ricerca -->
    <form action="{{ route('prodotto.search') }}" method="GET" id="search-form"
          style="display:flex; margin-bottom:24px; width: 95%; max-width: 500px; margin-left: auto; margin-right: auto;">
        <input placeholder="Cerca prodotto..." id="ricerca" name="search"
               style="flex:1; padding:8px 16px; border:1px solid #ccc; border-radius:6px 0 0 6px; min-width: 0;" autocomplete="off">

        <button class="src-button">
                Cerca
        </button>
    </form>


    <div style="width: 100%; display: flex; flex-wrap: wrap; justify-content: center; align-items: flex-start; box-sizing: border-box; overflow: hidden;">

        @cannot('isStaff')
        <div style="display: flex; flex-direction: column; flex: 1 1 250px; padding: 20px; border-right: 1px solid #e5e7eb; box-sizing: border-box; max-width: 100%;">
            <h3 style="margin-bottom: 12px; font-weight: 600; font-size: 22px">Filtra per tipologia:</h3>
            <a href="{{ route('prodotto.search') }}"
               class="filtro {{ !request('filtro') ? 'selected-filter' : '' }}"
               style="margin-bottom: 8px; display: block; color: black">
                azzera
            </a>
            @foreach($tipo_prodotti as $tipo)
                <a href="{{ route('prodotto.filtro', ['filtro' => $tipo->tipo]) }}"
                   class="filtro {{ request('filtro') == $tipo->tipo ? 'selected-filter' : '' }}"
                   style="margin-bottom: 8px; display: block; color: black">
                    {{ $tipo->tipo }}
                </a>
            @endforeach
        </div>
        @endcannot

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(min(250px, 100%), 1fr)); gap:20px; flex: 10 1 300px; padding: 20px; justify-content: center; max-width: 100%; box-sizing: border-box; overflow: hidden;"
             class="output" id="search-results">
            @include('prodotto.list')
        </div>
    </div>

@endsection


@push('styles')
<style>
    .filtro {
        text-decoration: underline;
    }
    .filtro.selected-filter {
        text-decoration: none;
        font-weight: bold;
    }

    /*puksante crea*/
    .create-btn{
        text-decoration: none;
        border: 2px solid orange;
        background: #ffb74d;
        position: absolute;
        right: 20px;
        font-size: 22px;
        border-radius: 3px;
        color: black;
        padding: 3px 7px;
    }
    .create-btn:hover{
        background: #f57c00;
        transition: 0.3s;
    }

    /*pulsante cerca*/
    .src-button{
        padding:8px 16px;
        border:none;
        background:#41ab5d;
        color:white;
        border-radius:0 6px 6px 0;
        cursor:pointer;
        transition: 0.3s;
    }
    .src-button:hover{
        background: #4e9a06;
    }
</style>
@endpush
