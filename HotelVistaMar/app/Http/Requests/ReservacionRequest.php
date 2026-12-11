<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservacionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'habitacion_id' => ['required', 'exists:habitaciones,id'],
            'fecha_entrada' => ['required', 'date', 'after_or_equal:today'],
            'fecha_salida' => ['required', 'date', 'after:fecha_entrada'],
            'servicios' => ['nullable', 'array'],
            'servicios.*' => ['nullable', 'integer', 'min:0', 'max:99'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Seleccioná el cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'habitacion_id.required' => 'Seleccioná la habitación.',
            'habitacion_id.exists' => 'La habitación seleccionada no existe.',
            'fecha_entrada.required' => 'La fecha de entrada es obligatoria.',
            'fecha_entrada.after_or_equal' => 'La fecha de entrada no puede ser anterior a hoy.',
            'fecha_salida.required' => 'La fecha de salida es obligatoria.',
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la de entrada.',
            'servicios.*.integer' => 'La cantidad del servicio debe ser un número entero.',
            'servicios.*.max' => 'La cantidad máxima por servicio es 99.',
        ];
    }
}