<?php

namespace app\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //rimettere questo finite le prove
        return auth()->user()->can('isAdmin');
        //return true;
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nome_cognome' => ['required', 'string', 'max:255', 'regex:/^[\pL]+(?:\s[\pL]+)+$/u'],
            'data_di_nascita' => ['required_if:ruolo,2','nullable', 'date'],
            'username' => ['required', 'string', 'max:255'],
            'centro_assistenza_id' => ['required_if:ruolo,2','nullable', 'exists:centro_assistenza,id'],
            'ruolo' => ['required', 'in:2,3'],
            'specializzazione' => ['required_if:ruolo,2','nullable', 'string', 'max:255'],
            'tipo_prodotto' => ['required_if:ruolo,3','nullable', 'string', 'max:255', 'exists:tipo_prodotto,tipo'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome_cognome.required' => 'Campo Nome e Cognome obbligatorio.',
            'nome_cognome.regex' => 'Inserire Nome e Cognome.',
            'data_di_nascita.required_if' => 'Seleziona una data di nascita.',
            'username.required' => 'Inserire un username.',
            'centro_assistenza_id.exists' => 'Seleziona un centro assistenza.',
            'centro_assistenza_id.required_if' => 'Seleziona un centro assistenza.',
            'ruolo.required' => 'Selezionare un ruolo.',
            'specializzazione.required_if' => 'Inserire una specializzazione.',
            'tipo_prodotto.required_if' => 'Seleziona una tipologia',
            'tipo_prodotto.string' => 'Seleziona una tipologia',
        ];
    }
}
