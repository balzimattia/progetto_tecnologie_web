<?php

namespace app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCentroRequest extends FormRequest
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
            'indirizzo' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255',],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'nome obbligatorio',
            'indirizzo.required' => 'seleziona un indirizzo',
            'telefono.required' => 'telefono obbligatorio',
            'email.required' => 'email obbligatoria',
            'email.email' => 'email non valida',
            ];
    }
}
