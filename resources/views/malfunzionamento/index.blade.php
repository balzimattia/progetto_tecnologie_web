@push('script')
    <script src="{{ asset('js/prodotti/malfunzionamento_crud.js') }}"></script>
@endpush

<div style="margin-top: 40px;">
    @auth
    @if(auth()->user()->can('isTecnicoCA') or (auth()->user()->can('isStaff') and auth()->user()->tipo_prodotto == $product->tipo_prodotto))
        <h2 style="font-size:24px; font-weight:bold; text-align:center; margin: 30px 0">MALFUNZIONAMENTI</h2>

        {{-- Barra di ricerca malfunzionamenti --}}
        <form action="{{ route('malfunzionamento.search') }}" method="GET" id="search-form"
              style="display:flex; margin-bottom:24px; width: 30%; justify-self: center">
            <input type="hidden" name="prodotto_id" value="{{ $product->id }}">
            <input placeholder="Cerca malfunzionamenti..." id="ricerca" name="search"
                   style="flex:1; padding:8px 16px; border:1px solid #ccc; border-radius:6px 0 0 6px;" autocomplete="off">

            <button class="src-button">
                Cerca
            </button>
        </form>

        <div style="margin:0 25%; min-width: 450px;">
            <!-- Lista malfunzionamenti -->
            @can('isStaff')
                @include('malfunzionamento.create')
            @endcan

            <div class="output" id="search-results">
                @include('malfunzionamento.list')
            </div>
        </div>
    @endif
    @endauth
</div>



<style>
    /*pulsante cerca*/
    .src-button{
        padding:8px 16px;
        border:none;
        background:cornflowerblue;
        color:white;
        border-radius:0 6px 6px 0;
        cursor:pointer;
        transition: 0.3s;
    }
    .src-button:hover{
        background: dodgerblue;
    }

    .rotated {
        transform: rotate(90deg);
    }

    .button-slide:hover{
        color: lightskyblue;
        border-bottom-color: lightskyblue !important;
    }
</style>

