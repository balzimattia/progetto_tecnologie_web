<button class="malfunzionamento-btn button-create"
        style="display: flex; justify-content: space-between; align-items: center; border: none;
                                       border-bottom: 3px solid black; background: none; width: 100%; font-size: 24px;
                                       font-weight: 600; padding: 10px 0;">
    Inserisci nuovo malfunzionamento
    <i class="fa-solid fa-angle-right" style="transition: transform 0.3s ease;"></i>
</button>

<div class="malfunzionamento-vista" style="display: none; border-bottom: 1px solid dimgrey">
    <form method="post" action="{{ route('malfunzionamento.store') }}" id="create-mal">
        @csrf
        <!-- id -->
        <input type="hidden" name="prodotto_id" value="{{ $product->id }}">

        <!-- titolo -->
        <input type="text" name="titolo" placeholder="Titolo del malfunzionamento..."
               style="width: 50%; border: none; border-bottom: 2px solid #000000; font-size: 20px; font-weight: bold; padding: 5px 0;
                                       outline: none;" autocomplete="off">
        <div class="ajax-error" id="error-titolo" style="color:red; font-size:13px; margin-top:4px; display:none;"></div>

        <!-- descrizione -->
        <div style="margin-top: 15px;">
            <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Descrizione</h3>
            <textarea name="descrizione" id="descrizione" rows="6"
                      placeholder="Inserisci la descrizione del malfunzionamento..."
                      style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; resize: vertical; outline: none;"></textarea>
            <div class="ajax-error" id="error-descrizione" style="color:red; font-size:13px; margin-top:4px; display:none;"></div>
        </div>

        <!-- soluzione -->
        <div style="margin-top: 15px;">
            <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Soluzione</h3>
            <textarea name="soluzione" id="soluzione" rows="6"
                      placeholder="Inserisci la soluzione del malfunzionamento..."
                      style="width: 100%; padding: 12px; border: 1px solid #e5e7eb; border-radius: 6px; resize: vertical; outline: none;"></textarea>
            <div class="ajax-error" id="error-soluzione" style="color:red; font-size:13px; margin-top:4px; display:none;"></div>
        </div>

        <div style="margin: 20px 0; display: flex; justify-content: right;">
            <x-primary-button type="submit">
                {{ __('Conferma') }}
            </x-primary-button>
        </div>
    </form>
</div>


<style>
    .button-create:hover{
        color: #41AB5D;
        border-bottom-color: #41AB5D !important;
    }
</style>
