<?php

namespace app\Http\Controllers;

use App\Models\TipoProdotto;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProdottoRequest;
use App\Models\Prodotto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProdottoController extends Controller
{
    /**
     * da la lista di prodotti nel db
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user?->hasRuolo(3)) $products = Prodotto::where('tipo_prodotto', $user->tipo_prodotto)->orderBy('nome', 'asc')->paginate(8)->withQueryString();
        else $products = Prodotto::orderBy('nome', 'asc')->paginate(8)->withQueryString();

        return $this->caricamentoIndex($request, $products);
    }


    /**
     * mostra un prodotto
     */
    public function show(string $id)
    {
        $product = Prodotto::find($id);
        $malfunctions = $product->malfunzionamenti()->get();
        return view('prodotto.show', compact('product', 'malfunctions'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipo_prodotti = TipoProdotto::orderBy('tipo', 'asc')->get();
        return view('prodotto.create', compact('tipo_prodotti'));
    }

    /**
     * aggiunge un prodotto al db
     */
    public function store(StoreProdottoRequest $request)
    {
        $product = new Prodotto;
        $product->fill($request->except('foto'));

        if (!TipoProdotto::exist($product->tipo_prodotto)) {
            $tipo = new TipoProdotto;
            $tipo->fill(['tipo' => $product->tipo_prodotto]);
            $tipo->save();
        }

        if ($request->hasFile('foto')) {
            $product->foto = basename($request->file('foto')->store('img/prodotti', 'public'));
        }

        $product->save();

        return redirect(route('prodotto.index', absolute: false));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Prodotto::find($id);
        return view('prodotto.edit', compact('product'));
    }

    /**
     * aggiorna prodotto
     */
    public function update(StoreProdottoRequest $request, string $id)
    {
        $product = Prodotto::findOrFail($id);
        $vecchia_foto = $product->foto;
        $product->fill($request->except('foto'));

        //sostituisce la foto
        if ($request->hasFile('foto')) {
            $product->foto = basename($request->file('foto')->store('img/prodotti', 'public'));

            if($vecchia_foto !== null) Storage::disk('public')->delete('img/prodotti/' . $vecchia_foto);
        }
        //nel caso si rimuova la foto e non se ne selezioni un altra
        elseif ($request->remove_flag === 'true') {
            $product->foto = null;
            Storage::disk('public')->delete('img/prodotti/' . $vecchia_foto);
        }

        $product->save();

        return redirect()->route('prodotto.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Prodotto::findOrFail($id);

        if($product->foto && File::exists(Storage::disk('public')->path('img/prodotti/'.$product->foto))) {
            Storage::disk('public')->delete('img/prodotti/' . $product->foto);
        }

        $product->delete();

        return redirect()->route('prodotto.index');
    }


    public function search(Request $request)
    {
        $products = Prodotto::search($request->search)->orderBy('nome', 'asc')->paginate(8)->withQueryString();

        return $this->caricamentoIndex($request, $products);
    }

    public function filtro(Request $request)
    {
        $products = Prodotto::filtra($request->filtro)->orderBy('nome', 'asc')->paginate(8)->withQueryString();

        return $this->caricamentoIndex($request, $products);
    }


    public function caricamentoIndex($request, $products)
    {
        if ($request->ajax()) {
            return response()->json([
                'view' => view('prodotto.list', compact('products'))->render(),
                //'pagination' => (string) $products->links(),
            ])->header('Vary', 'X-Requested-With');
            // header serve nel caso si torni indietro, per non vedere il json ma la pagina normale
        }

        $tipo_prodotti = TipoProdotto::all();
        return view('prodotto.index', compact('products', 'tipo_prodotti'));
    }
}
