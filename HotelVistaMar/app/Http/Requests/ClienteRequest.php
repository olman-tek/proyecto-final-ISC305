<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClienteRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['pais' => $this->input('pais', $this->route('cliente')?->pais ?? 'Honduras')]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'identidad' => [
                'required', 'regex:/^[0-9]{4}-[0-9]{4}-[0-9]{5}$/',
                Rule::unique('clientes', 'identidad')->ignore($this->route('cliente')),
            ],
            'rtn' => ['nullable', 'regex:/^[0-9]{14}$/'],
            'nombre' => ['required', 'string', 'max:60'],
            'apellido' => ['required', 'string', 'max:60'],
            'telefono' => ['nullable', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'correo' => ['nullable', 'email', 'max:100'],
            'pais' => ['required', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'identidad.required' => 'La identidad es obligatoria.',
            'identidad.regex' => 'La identidad debe tener el formato 0000-0000-00000.',
            'identidad.unique' => 'Ya existe un cliente con esa identidad.',
            'rtn.regex' => 'El RTN debe tener exactamente 14 dígitos, sin guiones.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 60 caracteres.',
            'apellido.required' => 'El apellido es obligatorio.',
            'apellido.max' => 'El apellido no puede superar los 60 caracteres.',
            'telefono.regex' => 'El teléfono solo puede llevar números, espacios, guiones y paréntesis (8 a 20 caracteres).',
            'correo.email' => 'Escribí un correo válido, por ejemplo nombre@correo.com.',
            'correo.max' => 'El correo no puede superar los 100 caracteres.',
            'pais.required' => 'El país es obligatorio.',
            'pais.max' => 'El país no puede superar los 80 caracteres.',
        ];
    }
}
