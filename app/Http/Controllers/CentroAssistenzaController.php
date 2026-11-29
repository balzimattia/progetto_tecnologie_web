<?php

namespace app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CentroAssistenza;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCentroRequest;

class CentroAssistenzaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $centri_assistenza = CentroAssistenza::all();
        return view('centro_assistenza.index', compact('centri_assistenza'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('centro_assistenza.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCentroRequest $request)
    {
        $centro_assistenza = new CentroAssistenza();
        $centro_assistenza->fill($request->all());

        $centro_assistenza->save();
        return redirect()->route('centro_assistenza.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $centro = CentroAssistenza::find($id);

        return view('centro_assistenza.show', compact('centro'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $centro = CentroAssistenza::find($id);
        return view('centro_assistenza.edit', compact('centro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCentroRequest $request, string $id)
    {
        $centro = CentroAssistenza::find($id);
        $centro->fill($request->all());

        $centro->save();
        return redirect()->route('centro_assistenza.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $centro = CentroAssistenza::find($id);
        $centro->delete();
        return redirect()->route('centro_assistenza.index');
    }
}
