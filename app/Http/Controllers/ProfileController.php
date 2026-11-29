<?php

namespace app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\CentroAssistenza;
use App\Models\TipoProdotto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request, string $id): View
    {
        $user = User::findOrFail($id);
        $centri = CentroAssistenza::orderBy('nome', 'asc')->get();
        $tipo_prodotti = TipoProdotto::orderBy('tipo', 'asc')->get();
        return view('profile.edit', compact('centri', 'user', 'tipo_prodotti'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, string $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->fill($request->validated());

        if ($request->ruolo == 3) {
                $user->data_di_nascita = null;
                $user->centro_assistenza_id = null;
                $user->specializzazione = null;
        }
        elseif ($request->ruolo == 2) {
            $user->tipo_prodotto = null;
        }

        $user->save();

        return Redirect::route('profile.edit', $user->id)->with('status', 'profile-updated');
    }

    /**
    public function delete()
    {
        $users = User::orderBy('nome_cognome', 'asc')->get();
        return view('profile.delete-user', compact('users'));
    }*/

    /**
     * Delete the user's account.
     */
    public function destroy(string $id): RedirectResponse
    {
        $user = User::find($id);
        $user->delete();

        return Redirect::route('profile.gestione');
    }

    public function gestione()
    {
        $users = User::orderBy('nome_cognome', 'asc')->get();
        return view('profile.user-gestione', compact('users'));
    }
}
