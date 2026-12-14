<?php

namespace App\Http\Requests;

use App\Models\Habitacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservacionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    protected function prepareForValidation(): void
    {
        $reservacion = $this->route('reservacion');
        $this->merge([
            'canal' => $this->input('canal', $reservacion?->canal ?? 'Directa'),
            'num_huespedes' => $this->input('num_huespedes', $reservacion?->num_huespedes ?? 1),
        ]);
    }

    public function rules(): array
    {
        $reservacion = $this->route('reservacion'); // null al crear

        $reglasEntrada = ['required', 'date'];
        if (! $reservacion || $this->input('fecha_entrada') !== $reservacion->fecha_entrada->toDateString()) {
            $reglasEntrada[] = 'after_or_equal:today';
        }

        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'canal' => ['required', Rule::in(\App\Models\Reservacion::CANALES)],
            'num_huespedes' => ['required', 'integer', 'min:1'],
            'habitacion_id' => $reservacion
                ? ['nullable', Rule::in([$reservacion->habitacion_id])]
                : ['required', 'exists:habitaciones,id'],
            'fecha_entrada' => $reglasEntrada,
            'fecha_salida' => ['required', 'date', 'after:fecha_entrada'],
            'servicios' => ['nullable', 'array'],
            'servicios.*' => ['nullable', 'integer', 'min:0', 'max:99'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            $reservacion = $this->route('reservacion');
            $habitacionId = $reservacion?->habitacion_id ?? $this->input('habitacion_id');
            $habitacion = $habitacionId ? Habitacion::find($habitacionId) : null;
            $huespedes = $this->input('num_huespedes');

            if ($habitacion && is_numeric($huespedes) && (int) $huespedes > $habitacion->capacidad) {
                $validator->errors()->add('num_huespedes', 'La cantidad de huéspedes no puede superar la capacidad de la habitación (' . $habitacion->capacidad . ').');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Seleccioná el cliente.',
            'cliente_id.exists' => 'El cliente seleccionado no existe.',
            'canal.required' => 'Seleccioná el canal de reservación.',
            'canal.in' => 'El canal seleccionado no es válido.',
            'num_huespedes.required' => 'Indicá la cantidad de huéspedes.',
            'num_huespedes.integer' => 'La cantidad de huéspedes debe ser un número entero.',
            'num_huespedes.min' => 'La cantidad mínima de huéspedes es 1.',
            'habitacion_id.required' => 'Seleccioná la habitación.',
            'habitacion_id.exists' => 'La habitación seleccionada no existe.',
            'habitacion_id.in' => 'La habitación de una reservación existente no se puede cambiar.',
            'fecha_entrada.required' => 'La fecha de entrada es obligatoria.',
            'fecha_entrada.after_or_equal' => 'La fecha de entrada no puede ser anterior a hoy.',
            'fecha_salida.required' => 'La fecha de salida es obligatoria.',
            'fecha_salida.after' => 'La fecha de salida debe ser posterior a la de entrada.',
            'servicios.*.integer' => 'La cantidad del servicio debe ser un número entero.',
            'servicios.*.max' => 'La cantidad máxima por servicio es 99.',
        ];
    }
}
