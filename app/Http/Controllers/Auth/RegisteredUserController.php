<?php

namespace app\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CentroAssistenza;
use App\Models\TipoProdotto;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $centri = CentroAssistenza::orderBy('nome', 'asc')->get();
        $tipo_prodotti = TipoProdotto::orderBy('tipo', 'asc')->get();
        return view('auth.register', compact('centri', 'tipo_prodotti'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome_cognome' => ['required', 'string', 'max:255', 'regex:/^[\pL]+(?:\s[\pL]+)+$/u'],
            'data_di_nascita' => ['required_if:ruolo,2','nullable', 'date'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'centro_assistenza_id' => ['required_if:ruolo,2','nullable', 'exists:centro_assistenza,id'],
            'ruolo' => ['required', 'in:2,3'],
            'specializzazione' => ['required_if:ruolo,2','nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'tipo_prodotto' => ['required_if:ruolo,3', 'nullable', 'string', 'exists:tipo_prodotto,tipo'],
            ],
            [
                'nome_cognome.required' => 'Campo Nome e Cognome obbligatorio.',
                'nome_cognome.regex' => 'Inserire Nome e Cognome.',
                'data_di_nascita.required_if' => 'Seleziona una data di nascita.',
                'username.required' => 'Inserire un username.',
                'username.unique' => 'Username già in uso.',
                'centro_assistenza_id.exists' => 'Seleziona un centro assistenza.',
                'centro_assistenza_id.required_if' => 'Seleziona un centro assistenza.',
                'ruolo.required' => 'Selezionare un ruolo.',
                'specializzazione.required_if' => 'Inserire una specializzazione.',
                'password.required' => 'Inserire una password.',
                'password.confirmed' => 'Le password non corrispondono.',
                'tipo_prodotto.required_if' => 'Seleziona una tipologia',
                'tipo_prodotto.string' => 'Seleziona una tipologia',
            ]);

        if ($request->ruolo == 3) {
            $request->merge([
                'data_di_nascita' => null,
                'centro_assistenza_id' => null,
                'specializzazione' => null,
            ]);
        }
        elseif ($request->ruolo == 2) {
            $request->merge([
                'tipo_prodotto' => null,
            ]);
        }

        $user = User::create([
            'nome_cognome' => $request->nome_cognome,
            'data_di_nascita' => $request->data_di_nascita,
            'username' => $request->username,
            'centro_assistenza_id' => $request->centro_assistenza_id,
            'ruolo' => $request->ruolo,
            'specializzazione' => $request->specializzazione,
            'password' => Hash::make($request->password),
            'tipo_prodotto' => $request->tipo_prodotto,
        ]);

        event(new Registered($user));

        return redirect(route('profile.gestione', absolute: false));
    }

}
