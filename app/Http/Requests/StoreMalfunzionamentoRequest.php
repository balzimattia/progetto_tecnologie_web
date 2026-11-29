<?php

namespace app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMalfunzionamentoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        //rimettere questo finite le prove
        return auth()->user()->can('isStaff');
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
            'prodotto_id' => ['required', 'string', 'max:255'],
            'titolo' => ['required', 'string', 'max:255'],
            'descrizione' => ['required', 'string'],
            'soluzione' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'prodotto_id.required' => 'prodotto obbligatorio',
            'titolo.required' => 'titolo obbligatorio',
            'descrizione.required' => 'descrizione obbligatoria',
            'soluzione.required' => 'soluzione obbligatoria',
        ];
    }
}

