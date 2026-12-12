<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FacturaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'nombre_cliente' => ['required', 'string', 'max:125'],
            'rtn_cliente' => ['nullable', 'regex:/^[0-9]{14}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_cliente.required' => 'El nombre del cliente es obligatorio.',
            'nombre_cliente.max' => 'El nombre no puede superar los 125 caracteres.',
            'rtn_cliente.regex' => 'El RTN debe tener exactamente 14 dígitos, sin guiones.',
        ];
    }
}