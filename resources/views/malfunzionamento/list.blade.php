@foreach($malfunctions as $malfunction)
    <div class="malfunzionamento-singolo">
        <button class="malfunzionamento-btn button-slide"
                style="display: flex; justify-content: space-between; align-items: center; border: none;
                               border-bottom: 3px solid black; background: none; width: 100%; font-size: 24px;
                               font-weight: 600; padding: 10px 0;">
            {{ $malfunction->titolo }}
            <i class="fa-solid fa-angle-right" style="transition: transform 0.3s ease;"></i>
        </button>

        <div class="malfunzionamento-vista" style="display:none;">
            <div style="padding:0 10%; margin: 15px 0; display: flex; justify-content: space-between; align-items: center;">
                <form method="post" action="{{ route('malfunzionamento.update', $malfunction->id) }}" class="edit-mal-form" style="flex:1;">
                    @csrf
                    @method('put')

                    <input type="hidden" name="prodotto_id" value="{{ $malfunction->prodotto_id }}">
                    <input type="hidden" name="titolo" value="{{ $malfunction->titolo }}">

                    <div style="flex: 1;">
                        <h4 style="font-size: 16px; font-weight: 500; margin-bottom: 5px;">Descrizione del problema</h4>
                        <p class="descrizione-area" style="font-size:14px; color:#666; margin-bottom:15px; white-space: pre-line;">{{ $malfunction->descrizione }}</p>

                        <h4 style="font-size: 16px; font-weight: 500; margin-bottom: 5px;">Soluzione del problema</h4>
                        <p class="soluzione-area" style="font-size:14px; color:#666; white-space: pre-line;">{{ $malfunction->soluzione }}</p>

                        <div class="sb-edit-btn" style="display:none; justify-content: right; gap: 50px; margin-top:20px;">
                            <x-back-button class="annulla-btn">
                                {{ __('Annulla') }}
                            </x-back-button>

                            <x-primary-button class="submit-btn" type="submit">
                                {{ __('Conferma') }}
                            </x-primary-button>
                        </div>
                    </div>
                </form>

                @can('isStaff')
                    <div class="edit-btn-container" style="display: flex; flex-direction: column; gap: 10px; margin-left: 30px;">
                        <button type="button" class="btn btn-sm btn-warning modifica-btn"
                           style="color: black; text-decoration: none">Modifica</button>

                        <form class="delete-btn" method="post" action="{{ route('malfunzionamento.destroy', $malfunction->id) }}" style="margin: 0;">
                            @csrf
                            @method('delete')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Sicuro di voler eliminare {{ $malfunction->titolo }}?')" type="submit"
                               style="color: black; text-decoration: none">
                                Elimina
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
@endforeach
