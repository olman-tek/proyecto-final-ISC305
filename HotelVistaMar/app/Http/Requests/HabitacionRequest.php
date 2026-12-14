<?php

namespace App\Http\Requests;

use App\Models\Habitacion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HabitacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero' => [
                'required', 'string', 'max:10',
                Rule::unique('habitaciones', 'numero')->ignore($this->route('habitacion')),
            ],
            'tipo' => ['required', Rule::in(Habitacion::TIPOS)],
            'capacidad' => ['required', 'integer', 'min:1', 'max:20'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'piso' => ['nullable', 'integer', 'min:0', 'max:200'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            'precio_noche' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'estado' => ['sometimes', 'required', Rule::in(Habitacion::ESTADOS)],
            'hora_checkin_estandar' => ['sometimes', 'required', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero.required' => 'El número de habitación es obligatorio.',
            'numero.max' => 'El número no puede tener más de 10 caracteres.',
            'numero.unique' => 'Ya existe una habitación con ese número.',
            'tipo.required' => 'Seleccioná el tipo de habitación.',
            'tipo.in' => 'El tipo seleccionado no es válido.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer' => 'La capacidad debe ser un número entero.',
            'capacidad.min' => 'La capacidad mínima es 1 persona.',
            'capacidad.max' => 'La capacidad máxima es 20 personas.',
            'descripcion.max' => 'La descripción no puede superar los 255 caracteres.',
            'piso.integer' => 'El piso debe ser un número entero.',
            'piso.min' => 'El piso no puede ser menor que 0.',
            'piso.max' => 'El piso no puede superar 200.',
            'observaciones.string' => 'Las observaciones deben ser texto.',
            'observaciones.max' => 'Las observaciones no pueden superar los 2000 caracteres.',
            'precio_noche.required' => 'El precio por noche es obligatorio.',
            'precio_noche.numeric' => 'El precio debe ser un número.',
            'precio_noche.min' => 'El precio debe ser mayor que cero.',
            'estado.required' => 'Seleccioná el estado de la habitación.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'hora_checkin_estandar.required' => 'La hora de check-in es obligatoria.',
            'hora_checkin_estandar.date_format' => 'La hora debe tener el formato HH:MM.',
        ];
    }
}
