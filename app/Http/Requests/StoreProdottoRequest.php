<?php

namespace app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProdottoRequest extends FormRequest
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
            'nome' => ['required', 'string', 'max:255'],
            'descrizione' => ['required', 'string'],
            'foto' => ['nullable', 'image'],
            'note_tecniche' => ['required', 'string'],
            'modalita_installazione' => ['required', 'string'],
            'tipo_prodotto' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Il nome è obbligatorio',
            'descrizione.required' => 'descrizione obbligatoria',
            'note_tecniche.required' => 'note tecniche obbligatorie',
            'modalita_installazione.required' => 'modalita installazione obbligatoria',
            'foto.image' => 'Il file deve essere un\'immagine valida',
            'tipo_prodotto.required' => 'Seleziona una tipologia',
            'tipo_prodotto.string' => 'Seleziona una tipologia',
        ];
    }
}
