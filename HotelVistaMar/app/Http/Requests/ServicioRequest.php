<?php

namespace App\Http\Requests;

use App\Models\Servicio;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => [
                'required', 'string', 'max:60',
                Rule::unique('servicios', 'nombre')->ignore($this->route('servicio')),
            ],
            'precio' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'categoria' => ['required', Rule::in(Servicio::CATEGORIAS)],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del servicio es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 60 caracteres.',
            'nombre.unique' => 'Ya existe un servicio con ese nombre.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio debe ser mayor que cero.',
            'precio.max' => 'El precio es demasiado alto.',
            'categoria.required' => 'Seleccioná la categoría del servicio.',
            'categoria.in' => 'La categoría seleccionada no es válida.',
        ];
    }
}
