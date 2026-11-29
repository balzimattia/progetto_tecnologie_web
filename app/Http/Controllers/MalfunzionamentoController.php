<?php

namespace app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMalfunzionamentoRequest;
use App\Models\Malfunzionamento;
use App\Models\Prodotto;
use Illuminate\Http\Request;

class MalfunzionamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMalfunzionamentoRequest $request)
    {
        $malfunction = new Malfunzionamento;
        $malfunction->fill($request->all());
        $malfunction->save();

        $product = Prodotto::find($malfunction->prodotto_id);
        $malfunctions = $product->malfunzionamenti()->orderBy('id', 'asc')->get();
        return $this->richiestaAjax($request, $product, $malfunctions);
    }

    /**
     * Display the specified resource.
     */
    public function index(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMalfunzionamentoRequest $request, string $id)
    {
        $malfunction = Malfunzionamento::find($id);
        $malfunction->fill($request->all());
        $malfunction->save();

        return response()->json(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $malfunction = Malfunzionamento::findOrFail($id);
        $malfunction->delete();

        $product = Prodotto::find($malfunction->prodotto_id);
        $malfunctions = $product->malfunzionamenti()->orderBy('id', 'asc')->get();
        return $this->richiestaAjax($request, $product, $malfunctions);
    }


    public function search(Request $request){
        $product = Prodotto::findOrFail($request->prodotto_id);
        $malfunctions = $product->malfunzionamenti()
            ->where('descrizione', 'like', "%{$request->search}%")
            ->orderBy('id', 'asc')
            ->get();

        return $this->richiestaAjax($request, $product, $malfunctions);
    }

    public function richiestaAjax($request, $product, $malfunctions)
    {
        if ($request->ajax()) {
            return response()->json([
                'view' => view('malfunzionamento.list', compact('product', 'malfunctions'))->render(),
            ])->header('Vary', 'X-Requested-With');
        }

        return view('prodotto.show', compact('product', 'malfunctions'));
    }
}
