@foreach($products as $product)
    <div class="card">
        <div class="card-inner">
            <a href="{{ route('prodotto.show', $product->id) }}" style="text-decoration:none; color:inherit; display: contents;">

                <div class="card-front">
                    <!-- Foto -->
                    @if($product->foto)
                        <img src="{{ asset('storage/img/prodotti/'.$product->foto) }}" alt="{{ $product->nome }}"
                             style="width:auto; height:85%; object-fit:cover;">
                    @else
                        <div style="width:100%; height:85%; background:#e5e7eb; display:flex; align-items:center; justify-content:center;">
                            <span style="color:#6b7280;">Nessuna foto</span>
                        </div>
                    @endif

                    <!-- Info prodotto -->
                    <div style="padding:10px; height: 15%; display: flex; align-items: center; justify-content: center; width: 100%;">
                        <h2 style="font-size:18px; font-weight:600; margin: 0; text-align: center;">
                            {{ Str::limit($product->nome, 20) }}
                        </h2>
                    </div>
                </div>

                <div class="card-back">
                    <p style="font-size:14px; color:white; margin:0;">
                        {{ Str::limit($product->descrizione, 180) }}
                    </p>

                    @can('isAdmin')
                        <div style="display: flex; gap: 5px;">
                            <a class="btn btn-sm btn-warning" href="{{ route('prodotto.edit', $product->id) }}" style="color: black; text-decoration: none">Modifica</a>

                            <form method="post" action="{{ route('prodotto.destroy', $product->id) }}">
                                @csrf
                                @method('delete')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Sicuro di voler eliminare {{ $product->nome }}?')" type="submit"
                                   style="color: black; text-decoration: none">
                                    Elimina
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
            </a>
        </div>
    </div>
@endforeach

<div class="ajax-pagination"
     style="grid-column: 1 / -1; width: 100%; display: flex; justify-content: center; align-items: center; margin-top: 40px;">
    {{ $products->links('pagination.pagination') }}
</div>
