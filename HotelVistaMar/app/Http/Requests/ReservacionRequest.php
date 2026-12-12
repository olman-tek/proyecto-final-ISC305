<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservacionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $reservacion = $this->route('reservacion'); // null al crear

        $reglasEntrada = ['required', 'date'];
        if (! $reservacion || $this->input('fecha_entrada') !== $reservacion->fecha_entrada->toDateString()) {
            $reglasEntrada[] = 'after_or_equal:today';
        }

        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'habitacion_id' => $reservacion ? ['nullable'] : ['required', 'exists:habitaciones,id'],
            'fecha_entrada' => $reglasEntrada,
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